<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ListGenerativeQuestionConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'generativeQuestionConfigs';
  protected $generativeQuestionConfigsType = GoogleCloudRetailV2GenerativeQuestionConfig::class;
  protected $generativeQuestionConfigsDataType = 'array';

  
  public function setGenerativeQuestionConfigs($generativeQuestionConfigs)
  {
    $this->generativeQuestionConfigs = $generativeQuestionConfigs;
  }
  
  public function getGenerativeQuestionConfigs()
  {
    return $this->generativeQuestionConfigs;
  }
}


class_alias(GoogleCloudRetailV2ListGenerativeQuestionConfigsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ListGenerativeQuestionConfigsResponse');
