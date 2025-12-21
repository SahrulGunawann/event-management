<?php


namespace Google\Service\CloudSearch;

class LabelRenamed extends \Google\Model
{
  
  public $oldCanonicalName;

  
  public function setOldCanonicalName($oldCanonicalName)
  {
    $this->oldCanonicalName = $oldCanonicalName;
  }
  
  public function getOldCanonicalName()
  {
    return $this->oldCanonicalName;
  }
}


class_alias(LabelRenamed::class, 'Google_Service_CloudSearch_LabelRenamed');
