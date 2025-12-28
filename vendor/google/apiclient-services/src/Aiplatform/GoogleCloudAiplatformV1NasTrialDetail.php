<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasTrialDetail extends \Google\Model
{
  
  public $name;
  
  public $parameters;
  protected $searchTrialType = GoogleCloudAiplatformV1NasTrial::class;
  protected $searchTrialDataType = '';
  protected $trainTrialType = GoogleCloudAiplatformV1NasTrial::class;
  protected $trainTrialDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setSearchTrial(GoogleCloudAiplatformV1NasTrial $searchTrial)
  {
    $this->searchTrial = $searchTrial;
  }
  
  public function getSearchTrial()
  {
    return $this->searchTrial;
  }
  
  public function setTrainTrial(GoogleCloudAiplatformV1NasTrial $trainTrial)
  {
    $this->trainTrial = $trainTrial;
  }
  
  public function getTrainTrial()
  {
    return $this->trainTrial;
  }
}


class_alias(GoogleCloudAiplatformV1NasTrialDetail::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasTrialDetail');
