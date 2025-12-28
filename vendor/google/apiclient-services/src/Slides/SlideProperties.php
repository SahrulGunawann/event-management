<?php


namespace Google\Service\Slides;

class SlideProperties extends \Google\Model
{
  
  public $isSkipped;
  
  public $layoutObjectId;
  
  public $masterObjectId;
  protected $notesPageType = Page::class;
  protected $notesPageDataType = '';

  
  public function setIsSkipped($isSkipped)
  {
    $this->isSkipped = $isSkipped;
  }
  
  public function getIsSkipped()
  {
    return $this->isSkipped;
  }
  
  public function setLayoutObjectId($layoutObjectId)
  {
    $this->layoutObjectId = $layoutObjectId;
  }
  
  public function getLayoutObjectId()
  {
    return $this->layoutObjectId;
  }
  
  public function setMasterObjectId($masterObjectId)
  {
    $this->masterObjectId = $masterObjectId;
  }
  
  public function getMasterObjectId()
  {
    return $this->masterObjectId;
  }
  
  public function setNotesPage(Page $notesPage)
  {
    $this->notesPage = $notesPage;
  }
  
  public function getNotesPage()
  {
    return $this->notesPage;
  }
}


class_alias(SlideProperties::class, 'Google_Service_Slides_SlideProperties');
