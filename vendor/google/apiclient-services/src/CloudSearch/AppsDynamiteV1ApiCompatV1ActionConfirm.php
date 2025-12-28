<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteV1ApiCompatV1ActionConfirm extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "dismissText" => "dismiss_text",
        "okText" => "ok_text",
  ];
  
  public $dismissText;
  
  public $okText;
  
  public $text;
  
  public $title;

  
  public function setDismissText($dismissText)
  {
    $this->dismissText = $dismissText;
  }
  
  public function getDismissText()
  {
    return $this->dismissText;
  }
  
  public function setOkText($okText)
  {
    $this->okText = $okText;
  }
  
  public function getOkText()
  {
    return $this->okText;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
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


class_alias(AppsDynamiteV1ApiCompatV1ActionConfirm::class, 'Google_Service_CloudSearch_AppsDynamiteV1ApiCompatV1ActionConfirm');
