<?php


namespace Google\Service\WorkspaceEvents;

class PayloadOptions extends \Google\Model
{
  
  public $fieldMask;
  
  public $includeResource;

  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setIncludeResource($includeResource)
  {
    $this->includeResource = $includeResource;
  }
  
  public function getIncludeResource()
  {
    return $this->includeResource;
  }
}


class_alias(PayloadOptions::class, 'Google_Service_WorkspaceEvents_PayloadOptions');
