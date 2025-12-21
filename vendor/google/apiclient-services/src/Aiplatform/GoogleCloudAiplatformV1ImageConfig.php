<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImageConfig extends \Google\Model
{
  
  public const PERSON_GENERATION_PERSON_GENERATION_UNSPECIFIED = 'PERSON_GENERATION_UNSPECIFIED';
  
  public const PERSON_GENERATION_ALLOW_ALL = 'ALLOW_ALL';
  
  public const PERSON_GENERATION_ALLOW_ADULT = 'ALLOW_ADULT';
  
  public const PERSON_GENERATION_ALLOW_NONE = 'ALLOW_NONE';
  
  public $aspectRatio;
  protected $imageOutputOptionsType = GoogleCloudAiplatformV1ImageConfigImageOutputOptions::class;
  protected $imageOutputOptionsDataType = '';
  
  public $imageSize;
  
  public $personGeneration;

  
  public function setAspectRatio($aspectRatio)
  {
    $this->aspectRatio = $aspectRatio;
  }
  
  public function getAspectRatio()
  {
    return $this->aspectRatio;
  }
  
  public function setImageOutputOptions(GoogleCloudAiplatformV1ImageConfigImageOutputOptions $imageOutputOptions)
  {
    $this->imageOutputOptions = $imageOutputOptions;
  }
  
  public function getImageOutputOptions()
  {
    return $this->imageOutputOptions;
  }
  
  public function setImageSize($imageSize)
  {
    $this->imageSize = $imageSize;
  }
  
  public function getImageSize()
  {
    return $this->imageSize;
  }
  
  public function setPersonGeneration($personGeneration)
  {
    $this->personGeneration = $personGeneration;
  }
  
  public function getPersonGeneration()
  {
    return $this->personGeneration;
  }
}


class_alias(GoogleCloudAiplatformV1ImageConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImageConfig');
