<?php


namespace Google\Service\Dataform;

class ResetWorkspaceChangesRequest extends \Google\Collection
{
  protected $collection_key = 'paths';
  
  public $clean;
  
  public $paths;

  
  public function setClean($clean)
  {
    $this->clean = $clean;
  }
  
  public function getClean()
  {
    return $this->clean;
  }
  
  public function setPaths($paths)
  {
    $this->paths = $paths;
  }
  
  public function getPaths()
  {
    return $this->paths;
  }
}


class_alias(ResetWorkspaceChangesRequest::class, 'Google_Service_Dataform_ResetWorkspaceChangesRequest');
