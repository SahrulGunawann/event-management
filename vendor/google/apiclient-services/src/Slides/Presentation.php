<?php


namespace Google\Service\Slides;

class Presentation extends \Google\Collection
{
  protected $collection_key = 'slides';
  protected $layoutsType = Page::class;
  protected $layoutsDataType = 'array';
  
  public $locale;
  protected $mastersType = Page::class;
  protected $mastersDataType = 'array';
  protected $notesMasterType = Page::class;
  protected $notesMasterDataType = '';
  protected $pageSizeType = Size::class;
  protected $pageSizeDataType = '';
  
  public $presentationId;
  
  public $revisionId;
  protected $slidesType = Page::class;
  protected $slidesDataType = 'array';
  
  public $title;

  
  public function setLayouts($layouts)
  {
    $this->layouts = $layouts;
  }
  
  public function getLayouts()
  {
    return $this->layouts;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setMasters($masters)
  {
    $this->masters = $masters;
  }
  
  public function getMasters()
  {
    return $this->masters;
  }
  
  public function setNotesMaster(Page $notesMaster)
  {
    $this->notesMaster = $notesMaster;
  }
  
  public function getNotesMaster()
  {
    return $this->notesMaster;
  }
  
  public function setPageSize(Size $pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPresentationId($presentationId)
  {
    $this->presentationId = $presentationId;
  }
  
  public function getPresentationId()
  {
    return $this->presentationId;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSlides($slides)
  {
    $this->slides = $slides;
  }
  
  public function getSlides()
  {
    return $this->slides;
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


class_alias(Presentation::class, 'Google_Service_Slides_Presentation');
