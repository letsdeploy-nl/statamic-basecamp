---
id: home
blueprint: page
title: Home
page_builder:
  -
    id: demo-hero
    type: hero
    hero_variant: stacked
    title: 'Every summit starts at basecamp'
    content: 'This page is built with the page builder. Edit it in the control panel, swap the sections around, and make it yours.'
    show_reviews: false
    show_badges: false
    show_usps: false
    enabled: true
  -
    id: demo-cards
    type: cards
    header_enabled: true
    header:
      variant: left
      heading: h2
      title: 'What you get'
    cards_source: custom
    cards_variant: default
    cards_items:
      -
        id: demo-card-1
        title: 'A page builder'
        icon: layout-three-columns
        content:
          - { type: paragraph, content: [{ type: text, text: 'Compose pages from sections: heroes, cards, FAQs, forms and more.' }] }
      -
        id: demo-card-2
        title: 'One theme file'
        icon: fieldtype-textarea
        content:
          - { type: paragraph, content: [{ type: text, text: 'Every color, font, width and radius is a token in resources/css/theme.css.' }] }
      -
        id: demo-card-3
        title: 'Yours to change'
        icon: replace
        content:
          - { type: paragraph, content: [{ type: text, text: 'All views, styles and fields are files in your site. Edit or delete what you like.' }] }
    settings:
      variant: secondary
      pattern: none
    enabled: true
  -
    id: demo-faq
    type: faq
    header_enabled: true
    header:
      variant: narrow
      heading: h2
      title: 'Questions'
    questions:
      -
        id: demo-question-1
        title: 'Where do I change the colors?'
        content:
          - { type: paragraph, content: [{ type: text, text: 'In resources/css/theme.css. Change the brand ramp for a full reskin.' }] }
      -
        id: demo-question-2
        title: 'How do I remove a section I do not need?'
        content:
          - { type: paragraph, content: [{ type: text, text: 'Remove its stanza from resources/fieldsets/page_builder.yaml and delete its folders.' }] }
    settings:
      variant: default
      pattern: none
    enabled: true
---
