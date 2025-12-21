<?php


namespace Google\Service\MigrationCenterAPI;

class BatchDeleteAssetsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $allowMissing;
  protected $cascadingRulesType = CascadingRule::class;
  protected $cascadingRulesDataType = 'array';
  
  public $names;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setCascadingRules($cascadingRules)
  {
    $this->cascadingRules = $cascadingRules;
  }
  
  public function getCascadingRules()
  {
    return $this->cascadingRules;
  }
  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(BatchDeleteAssetsRequest::class, 'Google_Service_MigrationCenterAPI_BatchDeleteAssetsRequest');
