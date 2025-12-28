<?php


namespace Google\Service\CustomSearchAPI;

class ResultLabels extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "labelWithOp" => "label_with_op",
  ];
  
  public $displayName;
  
  public $labelWithOp;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabelWithOp($labelWithOp)
  {
    $this->labelWithOp = $labelWithOp;
  }
  
  public function getLabelWithOp()
  {
    return $this->labelWithOp;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ResultLabels::class, 'Google_Service_CustomSearchAPI_ResultLabels');
