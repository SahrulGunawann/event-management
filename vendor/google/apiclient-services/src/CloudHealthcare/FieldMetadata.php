<?php


namespace Google\Service\CloudHealthcare;

class FieldMetadata extends \Google\Collection
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_TRANSFORM = 'TRANSFORM';
  
  public const ACTION_INSPECT_AND_TRANSFORM = 'INSPECT_AND_TRANSFORM';
  
  public const ACTION_DO_NOT_TRANSFORM = 'DO_NOT_TRANSFORM';
  protected $collection_key = 'paths';
  
  public $action;
  
  public $paths;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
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


class_alias(FieldMetadata::class, 'Google_Service_CloudHealthcare_FieldMetadata');
