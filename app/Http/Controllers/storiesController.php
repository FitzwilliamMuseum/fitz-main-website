<?php

namespace App\Http\Controllers;

use App\Models\Stories;
use Illuminate\Contracts\View\View;

class storiesController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        // Questions:
        // How is the order dictated?
        // How is the banner entry selected?
        // Do authors need to link?
        return view('stories.index', [
            'stories' => Stories::list()['data'] ?? []
        ]);
    }

    /**
     * @param string $slug
     */
    public function story(string $slug)
    {
        $data = Stories::find($slug);

        if (empty($data['data'])) {
            return response()->view('errors.404', [], 404);
        }

        $story = collect($data['data'])->first();

        // Sections and components are M2M: unwrap the junction rows and drop anything unpublished.
        // Sections order by their own sort field; components by the sort field on
        // story_sections_story_components, so each section orders its components independently.
        $story['sections'] = self::unwrap($story['sections'] ?? [], 'story_sections_id')
            ->sortBy(fn ($section) => [$section['sort'] ?? PHP_INT_MAX, $section['id']])
            ->map(function ($section) {
                $section['components'] = self::unwrap($section['components'] ?? [], 'story_components_id')
                    ->filter(fn ($component) => !empty($component['type']))
                    ->map(function ($component) {
                        $component['partial'] = 'stories.components.' . str_replace('_', '-', $component['type']);
                        $component['image_carousel_items'] = collect($component['image_carousel_items'] ?? [])
                            ->pluck('story_images_id')
                            ->filter(fn ($item) => is_array($item))
                            ->sortBy(fn ($item) => [$item['sort'] ?? PHP_INT_MAX, $item['id']])
                            ->values()
                            ->all();
                        return $component;
                    })
                    ->values()
                    ->all();
                return $section;
            })
            ->values()
            ->all();

        return view('stories.story', ['story' => $story]);
    }

    /**
     * Pull the related item out of each junction row (in the junction's sort order, if it has one),
     * keeping only published items.
     *
     * @param array $rows
     * @param string $key
     * @return \Illuminate\Support\Collection
     */
    private static function unwrap(array $rows, string $key)
    {
        return collect($rows)
            ->sortBy(fn ($row) => [$row['sort'] ?? PHP_INT_MAX, $row['id'] ?? 0])
            ->pluck($key)
            ->filter(fn ($item) => is_array($item) && ($item['status'] ?? null) === 'published');
    }
}
