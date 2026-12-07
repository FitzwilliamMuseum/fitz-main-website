# Stories content

Making a record of this in case CMS loses changes again.

Collections needed:

stories
- id: the listing sorts by it, newest first.
- status: both queries filter on published.
- slug: unique. /stories/{slug} looks it up and returns a 404 if nothing matches.
- title: shown on the listing page.
- hero_image: many-to-one link to files. It's fetched but nothing displays it yet.
- sections: many-to-many with story_sections

story_sections
    - label
    - sort: the controller orders sections by this field, so it belongs on story_sections itself, not on the link table.
    - background: select(lightgreen, grey, white, blue)
    - components: many-to-many link to story_components.

story_components
- label
- type:
    - button: text, text(url)
    - callout: text(title), textarea(content), text(button text), text(button link)
    - image_banner: file, text
    - image_carousel: o2m (story_images)
    - image_group: o2m (story_images)
    - image_and_text: file, text(caption), text(heading), wysiwyg(content), text(button text), text(button link)
    - image: file, text
    - text: wysiwyg
    - soundcloud: textarea(soundcloud_embed)

story_images
- file
- caption
- alt text

Each type will have it's own divider to help keep things tidy

### Justification

On other pages such as `plan-your-visit` a nested repeater is used but in this instance where images are used there would need to be additional API for every image displayed adding to the loading time.