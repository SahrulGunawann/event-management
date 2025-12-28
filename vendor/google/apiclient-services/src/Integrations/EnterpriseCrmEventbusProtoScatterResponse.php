<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoScatterResponse extends \Google\Collection
{
  protected $collection_key = 'responseParams';
  
  public $errorMsg;
  
  public $executionIds;
  
  public $isSuccessful;
  protected $responseParamsType = EnterpriseCrmEventbusProtoParameterEntry::class;
  protected $responseParamsDataType = 'array';
  protected $scatterElementType = EnterpriseCrmEventbusProtoParameterValueType::class;
  protected $scatterElementDataType = '';

  
  public function setErrorMsg($errorMsg)
  {
    $this->errorMsg = $errorMsg;
  }
  
  public function getErrorMsg()
  {
    return $this->errorMsg;
  }
  
  public function setExecutionIds($executionIds)
  {
    $this->executionIds = $executionIds;
  }
  
  public function getExecutionIds()
  {
    return $this->executionIds;
  }
  
  public function setIsSuccessful($isSuccessful)
  {
    $this->isSuccessful = $isSuccessful;
  }
  
  public function getIsSuccessful()
  {
    return $this->isSuccessful;
  }
  
  public function setResponseParams($responseParams)
  {
    $this->responseParams = $responseParams;
  }
  
  public function getResponseParams()
  {
    return $this->responseParams;
  }
  
  public function setScatterElement(EnterpriseCrmEventbusProtoParameterValueType $scatterElement)
  {
    $this->scatterElement = $scatterElement;
  }
  
  public function getScatterElement()
  {
    return $this->scatterElement;
  }
}


class_alias(EnterpriseCrmEventbusProtoScatterResponse::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoScatterResponse');
