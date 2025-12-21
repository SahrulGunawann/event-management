<?php


namespace Google\Service\Bigquery;

class ModelExtractOptions extends \Google\Model
{
  
  public $trialId;

  
  public function setTrialId($trialId)
  {
    $this->trialId = $trialId;
  }
  
  public function getTrialId()
  {
    return $this->trialId;
  }
}


class_alias(ModelExtractOptions::class, 'Google_Service_Bigquery_ModelExtractOptions');
