<?php

namespace Statamic\Providers;

use Illuminate\Support\ServiceProvider;
use Statamic\Fieldtypes\Bard\Augmentor;
use Statamic\Fieldtypes\Bard\Marks\Small;
use Statamic\Fieldtypes\Bard\SetNode;
use Tiptap\Extensions\TextAlign;
use Tiptap\Marks\Bold;
use Tiptap\Marks\Code;
use Tiptap\Marks\Italic;
use Tiptap\Marks\Strike;
use Tiptap\Marks\Subscript;
use Tiptap\Marks\Superscript;
use Tiptap\Marks\Underline;
use Tiptap\Nodes\Blockquote;
use Tiptap\Nodes\BulletList;
use Tiptap\Nodes\CodeBlock;
use Tiptap\Nodes\Document;
use Tiptap\Nodes\HardBreak;
use Tiptap\Nodes\Heading;
use Tiptap\Nodes\HorizontalRule;
use Tiptap\Nodes\ListItem;
use Tiptap\Nodes\OrderedList;
use Tiptap\Nodes\Paragraph;
use Tiptap\Nodes\Table;
use Tiptap\Nodes\TableCell;
use Tiptap\Nodes\TableHeader;
use Tiptap\Nodes\TableRow;
use Tiptap\Nodes\Text;

class BardServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Augmentor::addExtensions([
            'blockquote' => fn (): Blockquote => new \Tiptap\Nodes\Blockquote(),
            'bold' => fn (): Bold => new \Tiptap\Marks\Bold(),
            'bulletList' => fn (): BulletList => new \Tiptap\Nodes\BulletList(),
            'code' => fn (): Code => new \Tiptap\Marks\Code(),
            'codeBlock' => fn (): CodeBlock => new \Tiptap\Nodes\CodeBlock(),
            'document' => fn (): Document => new \Tiptap\Nodes\Document(),
            'hardBreak' => fn (): HardBreak => new \Tiptap\Nodes\HardBreak(),
            'heading' => fn (): Heading => new \Tiptap\Nodes\Heading(),
            'horizontalRule' => fn (): HorizontalRule => new \Tiptap\Nodes\HorizontalRule(),
            'image' => function ($bard, $options) {
                return $options['withStatamicImageUrls']
                    ? new \Statamic\Fieldtypes\Bard\StatamicImageNode
                    : new \Statamic\Fieldtypes\Bard\ImageNode;
            },
            'italic' => fn (): Italic => new \Tiptap\Marks\Italic(),
            'link' => function ($bard, $options) {
                return $options['withStatamicImageUrls']
                    ? new \Statamic\Fieldtypes\Bard\StatamicLinkMark
                    : new \Statamic\Fieldtypes\Bard\LinkMark;
            },
            'listItem' => fn (): ListItem => new \Tiptap\Nodes\ListItem(),
            'orderedList' => fn (): OrderedList => new \Tiptap\Nodes\OrderedList(),
            'paragraph' => fn (): Paragraph => new \Tiptap\Nodes\Paragraph(),
            'set' => fn (): SetNode => new \Statamic\Fieldtypes\Bard\SetNode(),
            'subscript' => fn (): Subscript => new \Tiptap\Marks\Subscript(),
            'superscript' => fn (): Superscript => new \Tiptap\Marks\Superscript(),
            'small' => fn (): Small => new \Statamic\Fieldtypes\Bard\Marks\Small(),
            'strike' => fn (): Strike => new \Tiptap\Marks\Strike(),
            'table' => fn (): Table => new \Tiptap\Nodes\Table(),
            'tableCell' => fn (): TableCell => new \Tiptap\Nodes\TableCell(),
            'tableHeader' => fn (): TableHeader => new \Tiptap\Nodes\TableHeader(),
            'tableRow' => fn (): TableRow => new \Tiptap\Nodes\TableRow(),
            'text' => fn (): Text => new \Tiptap\Nodes\Text(),
            'textAlign' => fn (): TextAlign => new \Tiptap\Extensions\TextAlign(['types' => ['heading', 'paragraph']]),
            'underline' => fn (): Underline => new \Tiptap\Marks\Underline(),
        ]);
    }
}
