<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Validatie voor het aanmaken én bewerken van een project in het beheer.
 */
class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null; // alleen ingelogde beheerder (route heeft ook 'auth')
    }

    /**
     * Invoer opschonen vóór de validatie:
     * - een lege slug wordt gemaakt van de titel
     * - "PHP, Laravel, SQL" wordt ['PHP', 'Laravel', 'SQL']
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: $this->input('title', '')),
            'tech' => collect(explode(',', (string) $this->input('tech')))
                ->map(fn (string $item) => trim($item))
                ->filter()
                ->unique()
                ->values()
                ->all(),
            'is_published' => $this->boolean('is_published'),
            'roadmap' => $this->roadmapItems(),
        ]);
    }

    /**
     * Roadmap-regels uit het formulier: lege regels weg, 'klaar' als boolean.
     * Een volledig lege roadmap wordt null.
     */
    private function roadmapItems(): ?array
    {
        $items = collect($this->input('roadmap', []))
            ->filter(fn ($item) => is_array($item) && trim((string) ($item['taak'] ?? '')) !== '')
            ->map(fn (array $item) => [
                'taak' => trim((string) $item['taak']),
                'klaar' => filter_var($item['klaar'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ])
            ->values();

        return $items->isEmpty() ? null : $items->all();
    }

    public function rules(): array
    {
        $project = $this->route('project'); // null bij aanmaken, Project-model bij bewerken

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'alpha_dash', 'max:150', Rule::unique('projects', 'slug')->ignore($project)],
            'summary' => ['required', 'string', 'max:300'],
            // Bij een project in ontwikkeling is het probleem optioneel.
            'problem' => [Rule::requiredIf($this->input('status') !== ProjectStatus::InDevelopment->value), 'nullable', 'string', 'max:5000'],
            'solution' => ['required', 'string', 'max:5000'],
            'learnings' => ['required', 'string', 'max:5000'],
            'tech' => ['required', 'array', 'min:1', 'max:15'],
            'tech.*' => ['string', 'max:40'],
            'role' => ['required', Rule::enum(ProjectRole::class)],
            'role_note' => ['nullable', 'string', 'max:150'],
            'badge' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'roadmap' => ['nullable', 'array', 'max:30'],
            'roadmap.*.taak' => ['required', 'string', 'max:150'],
            'roadmap.*.klaar' => ['boolean'],
            'verwachte_oplevering' => ['nullable', 'string', 'max:50'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['boolean'],

            // Nieuwe screenshots (max. 4 MB per afbeelding)
            'screenshots' => ['nullable', 'array', 'max:10'],
            'screenshots.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            // Bestaande screenshots: onderschrift aanpassen of verwijderen
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:150'],
            'delete_screenshots' => ['nullable', 'array'],
            'delete_screenshots.*' => ['integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'titel',
            'slug' => 'slug',
            'summary' => 'korte omschrijving',
            'problem' => 'probleem',
            'solution' => 'oplossing',
            'learnings' => 'wat ik geleerd heb',
            'tech' => 'technieken',
            'tech.*' => 'techniek',
            'role' => 'rol',
            'role_note' => 'toelichting rol',
            'badge' => 'label',
            'status' => 'status',
            'progress' => 'voortgang',
            'roadmap' => 'roadmap',
            'roadmap.*.taak' => 'roadmap-taak',
            'verwachte_oplevering' => 'verwachte oplevering',
            'github_url' => 'GitHub-link',
            'demo_url' => 'demo-link',
            'sort_order' => 'volgorde',
            'screenshots' => 'screenshots',
            'screenshots.*' => 'screenshot',
            'captions.*' => 'onderschrift',
        ];
    }

    /**
     * Alleen de velden die direct in de projects-tabel horen.
     */
    public function projectData(): array
    {
        return [
            ...$this->safe()->except(['screenshots', 'captions', 'delete_screenshots']),
            'sort_order' => (int) $this->validated('sort_order', 0),
        ];
    }
}
