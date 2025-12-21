<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagQuery extends \Google\Model
{
  protected $ragRetrievalConfigType = GoogleCloudAiplatformV1RagRetrievalConfig::class;
  protected $ragRetrievalConfigDataType = '';
  
  public $text;

  
  public function setRagRetrievalConfig(GoogleCloudAiplatformV1RagRetrievalConfig $ragRetrievalConfig)
  {
    $this->ragRetrievalConfig = $ragRetrievalConfig;
  }
  
  public function getRagRetrievalConfig()
  {
    return $this->ragRetrievalConfig;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudAiplatformV1RagQuery::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagQuery');
