<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV2betaAnalyzeConsumerPolicyResponse extends \Google\Collection
{
  protected $collection_key = 'analysis';
  protected $analysisType = GoogleApiServiceusageV2betaAnalysis::class;
  protected $analysisDataType = 'array';

  
  public function setAnalysis($analysis)
  {
    $this->analysis = $analysis;
  }
  
  public function getAnalysis()
  {
    return $this->analysis;
  }
}


class_alias(GoogleApiServiceusageV2betaAnalyzeConsumerPolicyResponse::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV2betaAnalyzeConsumerPolicyResponse');
