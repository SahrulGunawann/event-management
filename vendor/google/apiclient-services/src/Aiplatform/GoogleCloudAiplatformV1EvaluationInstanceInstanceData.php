<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceInstanceData extends \Google\Model
{
  protected $contentsType = GoogleCloudAiplatformV1EvaluationInstanceInstanceDataContents::class;
  protected $contentsDataType = '';
  
  public $text;

  
  public function setContents(GoogleCloudAiplatformV1EvaluationInstanceInstanceDataContents $contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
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


class_alias(GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceInstanceData');
