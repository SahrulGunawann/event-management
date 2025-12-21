<?php


namespace Google\Service\Compute;

class WeightedBackendService extends \Google\Model
{
  
  public $backendService;
  protected $headerActionType = HttpHeaderAction::class;
  protected $headerActionDataType = '';
  
  public $weight;

  
  public function setBackendService($backendService)
  {
    $this->backendService = $backendService;
  }
  
  public function getBackendService()
  {
    return $this->backendService;
  }
  
  public function setHeaderAction(HttpHeaderAction $headerAction)
  {
    $this->headerAction = $headerAction;
  }
  
  public function getHeaderAction()
  {
    return $this->headerAction;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(WeightedBackendService::class, 'Google_Service_Compute_WeightedBackendService');
