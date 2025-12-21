<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1EvaluationJobAlertConfig extends \Google\Model
{
  
  public $email;
  
  public $minAcceptableMeanAveragePrecision;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  public function setMinAcceptableMeanAveragePrecision($minAcceptableMeanAveragePrecision)
  {
    $this->minAcceptableMeanAveragePrecision = $minAcceptableMeanAveragePrecision;
  }
  public function getMinAcceptableMeanAveragePrecision()
  {
    return $this->minAcceptableMeanAveragePrecision;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1EvaluationJobAlertConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1EvaluationJobAlertConfig');
