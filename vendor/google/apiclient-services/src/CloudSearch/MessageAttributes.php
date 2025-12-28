<?php


namespace Google\Service\CloudSearch;

class MessageAttributes extends \Google\Model
{
  
  public $isTombstone;

  
  public function setIsTombstone($isTombstone)
  {
    $this->isTombstone = $isTombstone;
  }
  
  public function getIsTombstone()
  {
    return $this->isTombstone;
  }
}


class_alias(MessageAttributes::class, 'Google_Service_CloudSearch_MessageAttributes');
