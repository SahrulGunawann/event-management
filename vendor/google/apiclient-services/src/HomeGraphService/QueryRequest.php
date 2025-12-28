<?php


namespace Google\Service\HomeGraphService;

class QueryRequest extends \Google\Collection
{
  protected $collection_key = 'inputs';
  
  public $agentUserId;
  protected $inputsType = QueryRequestInput::class;
  protected $inputsDataType = 'array';
  
  public $requestId;

  
  public function setAgentUserId($agentUserId)
  {
    $this->agentUserId = $agentUserId;
  }
  
  public function getAgentUserId()
  {
    return $this->agentUserId;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(QueryRequest::class, 'Google_Service_HomeGraphService_QueryRequest');
