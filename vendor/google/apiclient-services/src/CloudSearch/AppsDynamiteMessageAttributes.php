<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessageAttributes extends \Google\Model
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


class_alias(AppsDynamiteMessageAttributes::class, 'Google_Service_CloudSearch_AppsDynamiteMessageAttributes');
