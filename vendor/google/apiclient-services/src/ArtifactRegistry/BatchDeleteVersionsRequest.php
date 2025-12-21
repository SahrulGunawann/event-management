<?php


namespace Google\Service\ArtifactRegistry;

class BatchDeleteVersionsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;
  
  public $validateOnly;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(BatchDeleteVersionsRequest::class, 'Google_Service_ArtifactRegistry_BatchDeleteVersionsRequest');
