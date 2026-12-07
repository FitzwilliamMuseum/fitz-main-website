<?php

namespace App\Models;

use App\DirectUs;

class Stories extends Model
{
    /**
     * @var string
     */
    protected static string $table = 'stories';

    /**
     * Path to a component, through the stories_story_sections and
     * story_sections_story_components junction tables
     */
    private const COMPONENT = 'sections.story_sections_id.components.story_components_id.';

    /**
     * Explicit field list so each component's file fields and carousel images are expanded
     *
     * @var string
     */
    protected static string $fields = '*,hero_image.*,'
        . 'sections.id,'
        . 'sections.story_sections_id.*,'
        . 'sections.story_sections_id.components.id,'
        . 'sections.story_sections_id.components.sort,'
        . self::COMPONENT . '*,'
        . self::COMPONENT . 'image_image.*,'
        . self::COMPONENT . 'image_banner_image.*,'
        . self::COMPONENT . 'image_and_text_image.*,'
        . self::COMPONENT . 'image_carousel_items.id,'
        . self::COMPONENT . 'image_carousel_items.story_images_id.*,'
        . self::COMPONENT . 'image_carousel_items.story_images_id.image.*';

    /**
     * @param int $limit
     * @return array
     */
    public static function list(int $limit = 100): array
    {
        $api = new DirectUs(
            self::$table,
            array(
                'fields' => '*,hero_image.*',
                'filter[status][eq]' => 'published',
                'meta' => 'result_count,total_count,type',
                'sort' => '-id',
                'limit' => $limit
            )
        );
        return $api->getData();
    }

    /**
     * @param string $slug
     * @return array
     */
    public static function find(string $slug): array
    {
        $api = new DirectUs(
            self::$table,
            array(
                'fields' => self::$fields,
                'filter[slug][eq]' => $slug,
                'filter[status][eq]' => 'published',
                'meta' => '*'
            )
        );
        return $api->getData();
    }
}
