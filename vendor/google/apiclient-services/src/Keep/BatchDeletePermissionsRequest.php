<?php


namespace Google\Service\Keep;

class BatchDeletePermissionsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(BatchDeletePermissionsRequest::class, 'Google_Service_Keep_BatchDeletePermissionsRequest');
