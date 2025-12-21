<?php


namespace Google\Service\Docs;

class Document extends \Google\Collection
{
  
  public const SUGGESTIONS_VIEW_MODE_DEFAULT_FOR_CURRENT_ACCESS = 'DEFAULT_FOR_CURRENT_ACCESS';
  
  public const SUGGESTIONS_VIEW_MODE_SUGGESTIONS_INLINE = 'SUGGESTIONS_INLINE';
  
  public const SUGGESTIONS_VIEW_MODE_PREVIEW_SUGGESTIONS_ACCEPTED = 'PREVIEW_SUGGESTIONS_ACCEPTED';
  
  public const SUGGESTIONS_VIEW_MODE_PREVIEW_WITHOUT_SUGGESTIONS = 'PREVIEW_WITHOUT_SUGGESTIONS';
  protected $collection_key = 'tabs';
  protected $bodyType = Body::class;
  protected $bodyDataType = '';
  
  public $documentId;
  protected $documentStyleType = DocumentStyle::class;
  protected $documentStyleDataType = '';
  protected $footersType = Footer::class;
  protected $footersDataType = 'map';
  protected $footnotesType = Footnote::class;
  protected $footnotesDataType = 'map';
  protected $headersType = Header::class;
  protected $headersDataType = 'map';
  protected $inlineObjectsType = InlineObject::class;
  protected $inlineObjectsDataType = 'map';
  protected $listsType = DocsList::class;
  protected $listsDataType = 'map';
  protected $namedRangesType = NamedRanges::class;
  protected $namedRangesDataType = 'map';
  protected $namedStylesType = NamedStyles::class;
  protected $namedStylesDataType = '';
  protected $positionedObjectsType = PositionedObject::class;
  protected $positionedObjectsDataType = 'map';
  
  public $revisionId;
  protected $suggestedDocumentStyleChangesType = SuggestedDocumentStyle::class;
  protected $suggestedDocumentStyleChangesDataType = 'map';
  protected $suggestedNamedStylesChangesType = SuggestedNamedStyles::class;
  protected $suggestedNamedStylesChangesDataType = 'map';
  
  public $suggestionsViewMode;
  protected $tabsType = Tab::class;
  protected $tabsDataType = 'array';
  
  public $title;

  
  public function setBody(Body $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setDocumentId($documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
  
  public function setDocumentStyle(DocumentStyle $documentStyle)
  {
    $this->documentStyle = $documentStyle;
  }
  
  public function getDocumentStyle()
  {
    return $this->documentStyle;
  }
  
  public function setFooters($footers)
  {
    $this->footers = $footers;
  }
  
  public function getFooters()
  {
    return $this->footers;
  }
  
  public function setFootnotes($footnotes)
  {
    $this->footnotes = $footnotes;
  }
  
  public function getFootnotes()
  {
    return $this->footnotes;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setInlineObjects($inlineObjects)
  {
    $this->inlineObjects = $inlineObjects;
  }
  
  public function getInlineObjects()
  {
    return $this->inlineObjects;
  }
  
  public function setLists($lists)
  {
    $this->lists = $lists;
  }
  
  public function getLists()
  {
    return $this->lists;
  }
  
  public function setNamedRanges($namedRanges)
  {
    $this->namedRanges = $namedRanges;
  }
  
  public function getNamedRanges()
  {
    return $this->namedRanges;
  }
  
  public function setNamedStyles(NamedStyles $namedStyles)
  {
    $this->namedStyles = $namedStyles;
  }
  
  public function getNamedStyles()
  {
    return $this->namedStyles;
  }
  
  public function setPositionedObjects($positionedObjects)
  {
    $this->positionedObjects = $positionedObjects;
  }
  
  public function getPositionedObjects()
  {
    return $this->positionedObjects;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSuggestedDocumentStyleChanges($suggestedDocumentStyleChanges)
  {
    $this->suggestedDocumentStyleChanges = $suggestedDocumentStyleChanges;
  }
  
  public function getSuggestedDocumentStyleChanges()
  {
    return $this->suggestedDocumentStyleChanges;
  }
  
  public function setSuggestedNamedStylesChanges($suggestedNamedStylesChanges)
  {
    $this->suggestedNamedStylesChanges = $suggestedNamedStylesChanges;
  }
  
  public function getSuggestedNamedStylesChanges()
  {
    return $this->suggestedNamedStylesChanges;
  }
  
  public function setSuggestionsViewMode($suggestionsViewMode)
  {
    $this->suggestionsViewMode = $suggestionsViewMode;
  }
  
  public function getSuggestionsViewMode()
  {
    return $this->suggestionsViewMode;
  }
  
  public function setTabs($tabs)
  {
    $this->tabs = $tabs;
  }
  
  public function getTabs()
  {
    return $this->tabs;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Document::class, 'Google_Service_Docs_Document');
