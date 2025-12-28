<?php


namespace Google\Service\CloudAsset;

class AnalyzerOrgPolicy extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $appliedResource;
  
  public $attachedResource;
  
  public $inheritFromParent;
  
  public $reset;
  protected $rulesType = GoogleCloudAssetV1Rule::class;
  protected $rulesDataType = 'array';

  
  public function setAppliedResource($appliedResource)
  {
    $this->appliedResource = $appliedResource;
  }
  
  public function getAppliedResource()
  {
    return $this->appliedResource;
  }
  
  public function setAttachedResource($attachedResource)
  {
    $this->attachedResource = $attachedResource;
  }
  
  public function getAttachedResource()
  {
    return $this->attachedResource;
  }
  
  public function setInheritFromParent($inheritFromParent)
  {
    $this->inheritFromParent = $inheritFromParent;
  }
  
  public function getInheritFromParent()
  {
    return $this->inheritFromParent;
  }
  
  public function setReset($reset)
  {
    $this->reset = $reset;
  }
  
  public function getReset()
  {
    return $this->reset;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(AnalyzerOrgPolicy::class, 'Google_Service_CloudAsset_AnalyzerOrgPolicy');
