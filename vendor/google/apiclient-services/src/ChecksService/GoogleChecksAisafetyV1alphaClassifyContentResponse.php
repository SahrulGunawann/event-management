<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaClassifyContentResponse extends \Google\Collection
{
  protected $collection_key = 'policyResults';
  protected $policyResultsType = GoogleChecksAisafetyV1alphaClassifyContentResponsePolicyResult::class;
  protected $policyResultsDataType = 'array';

  
  public function setPolicyResults($policyResults)
  {
    $this->policyResults = $policyResults;
  }
  
  public function getPolicyResults()
  {
    return $this->policyResults;
  }
}


class_alias(GoogleChecksAisafetyV1alphaClassifyContentResponse::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaClassifyContentResponse');
