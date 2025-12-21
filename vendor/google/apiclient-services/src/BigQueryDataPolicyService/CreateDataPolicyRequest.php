<?php


namespace Google\Service\BigQueryDataPolicyService;

class CreateDataPolicyRequest extends \Google\Model
{
  protected $dataPolicyType = DataPolicy::class;
  protected $dataPolicyDataType = '';
  
  public $dataPolicyId;

  
  public function setDataPolicy(DataPolicy $dataPolicy)
  {
    $this->dataPolicy = $dataPolicy;
  }
  
  public function getDataPolicy()
  {
    return $this->dataPolicy;
  }
  
  public function setDataPolicyId($dataPolicyId)
  {
    $this->dataPolicyId = $dataPolicyId;
  }
  
  public function getDataPolicyId()
  {
    return $this->dataPolicyId;
  }
}


class_alias(CreateDataPolicyRequest::class, 'Google_Service_BigQueryDataPolicyService_CreateDataPolicyRequest');
