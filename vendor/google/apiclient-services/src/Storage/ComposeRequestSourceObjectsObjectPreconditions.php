<?php


namespace Google\Service\Storage;

class ComposeRequestSourceObjectsObjectPreconditions extends \Google\Model
{
  
  public $ifGenerationMatch;

  
  public function setIfGenerationMatch($ifGenerationMatch)
  {
    $this->ifGenerationMatch = $ifGenerationMatch;
  }
  
  public function getIfGenerationMatch()
  {
    return $this->ifGenerationMatch;
  }
}


class_alias(ComposeRequestSourceObjectsObjectPreconditions::class, 'Google_Service_Storage_ComposeRequestSourceObjectsObjectPreconditions');
