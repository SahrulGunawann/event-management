<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsResponse extends \Google\Collection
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


class_alias(GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsResponse');
