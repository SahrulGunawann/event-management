<?php


namespace Google\Service\ServiceUsage;

class AnalyzeConsumerPolicyResponse extends \Google\Collection
{
  protected $collection_key = 'analysis';
  protected $analysisType = Analysis::class;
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


class_alias(AnalyzeConsumerPolicyResponse::class, 'Google_Service_ServiceUsage_AnalyzeConsumerPolicyResponse');
