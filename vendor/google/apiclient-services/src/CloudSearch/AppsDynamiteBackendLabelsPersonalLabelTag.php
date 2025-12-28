<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteBackendLabelsPersonalLabelTag extends \Google\Model
{
  
  public $labelId;

  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
}


class_alias(AppsDynamiteBackendLabelsPersonalLabelTag::class, 'Google_Service_CloudSearch_AppsDynamiteBackendLabelsPersonalLabelTag');
