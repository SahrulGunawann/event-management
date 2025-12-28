<?php


namespace Google\Service\Dfareporting;

class CreativeOptimizationConfiguration extends \Google\Collection
{
  public const OPTIMIZATION_MODEL_CLICK = 'CLICK';
  public const OPTIMIZATION_MODEL_POST_CLICK = 'POST_CLICK';
  public const OPTIMIZATION_MODEL_POST_IMPRESSION = 'POST_IMPRESSION';
  public const OPTIMIZATION_MODEL_POST_CLICK_AND_IMPRESSION = 'POST_CLICK_AND_IMPRESSION';
  public const OPTIMIZATION_MODEL_VIDEO_COMPLETION = 'VIDEO_COMPLETION';
  protected $collection_key = 'optimizationActivitys';
  
  public $id;
  
  public $name;
  protected $optimizationActivitysType = OptimizationActivity::class;
  protected $optimizationActivitysDataType = 'array';
  
  public $optimizationModel;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptimizationActivitys($optimizationActivitys)
  {
    $this->optimizationActivitys = $optimizationActivitys;
  }
  
  public function getOptimizationActivitys()
  {
    return $this->optimizationActivitys;
  }
  
  public function setOptimizationModel($optimizationModel)
  {
    $this->optimizationModel = $optimizationModel;
  }
  
  public function getOptimizationModel()
  {
    return $this->optimizationModel;
  }
}


class_alias(CreativeOptimizationConfiguration::class, 'Google_Service_Dfareporting_CreativeOptimizationConfiguration');
