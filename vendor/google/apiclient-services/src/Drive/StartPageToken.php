<?php


namespace Google\Service\Drive;

class StartPageToken extends \Google\Model
{
  
  public $kind;
  
  public $startPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setStartPageToken($startPageToken)
  {
    $this->startPageToken = $startPageToken;
  }
  
  public function getStartPageToken()
  {
    return $this->startPageToken;
  }
}


class_alias(StartPageToken::class, 'Google_Service_Drive_StartPageToken');
