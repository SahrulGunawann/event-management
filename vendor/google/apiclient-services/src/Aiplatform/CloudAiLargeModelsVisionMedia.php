<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionMedia extends \Google\Model
{
  protected $imageType = CloudAiLargeModelsVisionImage::class;
  protected $imageDataType = '';
  protected $videoType = CloudAiLargeModelsVisionVideo::class;
  protected $videoDataType = '';

  
  public function setImage(CloudAiLargeModelsVisionImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setVideo(CloudAiLargeModelsVisionVideo $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(CloudAiLargeModelsVisionMedia::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionMedia');
