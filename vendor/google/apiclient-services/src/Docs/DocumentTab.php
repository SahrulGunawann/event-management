<?php


namespace Google\Service\Docs;

class DocumentTab extends \Google\Model
{
  protected $bodyType = Body::class;
  protected $bodyDataType = '';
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
  protected $suggestedDocumentStyleChangesType = SuggestedDocumentStyle::class;
  protected $suggestedDocumentStyleChangesDataType = 'map';
  protected $suggestedNamedStylesChangesType = SuggestedNamedStyles::class;
  protected $suggestedNamedStylesChangesDataType = 'map';

  
  public function setBody(Body $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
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
}


class_alias(DocumentTab::class, 'Google_Service_Docs_DocumentTab');
