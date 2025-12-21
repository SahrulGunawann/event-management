<?php


namespace Google\Service\Slides;

class Page extends \Google\Collection
{
  
  public const PAGE_TYPE_SLIDE = 'SLIDE';
  
  public const PAGE_TYPE_MASTER = 'MASTER';
  
  public const PAGE_TYPE_LAYOUT = 'LAYOUT';
  
  public const PAGE_TYPE_NOTES = 'NOTES';
  
  public const PAGE_TYPE_NOTES_MASTER = 'NOTES_MASTER';
  protected $collection_key = 'pageElements';
  protected $layoutPropertiesType = LayoutProperties::class;
  protected $layoutPropertiesDataType = '';
  protected $masterPropertiesType = MasterProperties::class;
  protected $masterPropertiesDataType = '';
  protected $notesPropertiesType = NotesProperties::class;
  protected $notesPropertiesDataType = '';
  
  public $objectId;
  protected $pageElementsType = PageElement::class;
  protected $pageElementsDataType = 'array';
  protected $pagePropertiesType = PageProperties::class;
  protected $pagePropertiesDataType = '';
  
  public $pageType;
  
  public $revisionId;
  protected $slidePropertiesType = SlideProperties::class;
  protected $slidePropertiesDataType = '';

  
  public function setLayoutProperties(LayoutProperties $layoutProperties)
  {
    $this->layoutProperties = $layoutProperties;
  }
  
  public function getLayoutProperties()
  {
    return $this->layoutProperties;
  }
  
  public function setMasterProperties(MasterProperties $masterProperties)
  {
    $this->masterProperties = $masterProperties;
  }
  
  public function getMasterProperties()
  {
    return $this->masterProperties;
  }
  
  public function setNotesProperties(NotesProperties $notesProperties)
  {
    $this->notesProperties = $notesProperties;
  }
  
  public function getNotesProperties()
  {
    return $this->notesProperties;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setPageElements($pageElements)
  {
    $this->pageElements = $pageElements;
  }
  
  public function getPageElements()
  {
    return $this->pageElements;
  }
  
  public function setPageProperties(PageProperties $pageProperties)
  {
    $this->pageProperties = $pageProperties;
  }
  
  public function getPageProperties()
  {
    return $this->pageProperties;
  }
  
  public function setPageType($pageType)
  {
    $this->pageType = $pageType;
  }
  
  public function getPageType()
  {
    return $this->pageType;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSlideProperties(SlideProperties $slideProperties)
  {
    $this->slideProperties = $slideProperties;
  }
  
  public function getSlideProperties()
  {
    return $this->slideProperties;
  }
}


class_alias(Page::class, 'Google_Service_Slides_Page');
