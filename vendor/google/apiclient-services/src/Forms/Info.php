<?php


namespace Google\Service\Forms;

class Info extends \Google\Model
{
  
  public $description;
  
  public $documentTitle;
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDocumentTitle($documentTitle)
  {
    $this->documentTitle = $documentTitle;
  }
  
  public function getDocumentTitle()
  {
    return $this->documentTitle;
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


class_alias(Info::class, 'Google_Service_Forms_Info');
