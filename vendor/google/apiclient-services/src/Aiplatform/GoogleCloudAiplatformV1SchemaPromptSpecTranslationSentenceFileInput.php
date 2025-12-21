<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecTranslationSentenceFileInput extends \Google\Model
{
  protected $fileInputSourceType = GoogleCloudAiplatformV1SchemaPromptSpecTranslationFileInputSource::class;
  protected $fileInputSourceDataType = '';
  protected $gcsInputSourceType = GoogleCloudAiplatformV1SchemaPromptSpecTranslationGcsInputSource::class;
  protected $gcsInputSourceDataType = '';

  
  public function setFileInputSource(GoogleCloudAiplatformV1SchemaPromptSpecTranslationFileInputSource $fileInputSource)
  {
    $this->fileInputSource = $fileInputSource;
  }
  
  public function getFileInputSource()
  {
    return $this->fileInputSource;
  }
  
  public function setGcsInputSource(GoogleCloudAiplatformV1SchemaPromptSpecTranslationGcsInputSource $gcsInputSource)
  {
    $this->gcsInputSource = $gcsInputSource;
  }
  
  public function getGcsInputSource()
  {
    return $this->gcsInputSource;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecTranslationSentenceFileInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecTranslationSentenceFileInput');
