<?php


namespace Google\Service\ToolResults;

class Image extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $sourceImageType = ToolOutputReference::class;
  protected $sourceImageDataType = '';
  
  public $stepId;
  protected $thumbnailType = Thumbnail::class;
  protected $thumbnailDataType = '';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setSourceImage(ToolOutputReference $sourceImage)
  {
    $this->sourceImage = $sourceImage;
  }
  
  public function getSourceImage()
  {
    return $this->sourceImage;
  }
  
  public function setStepId($stepId)
  {
    $this->stepId = $stepId;
  }
  
  public function getStepId()
  {
    return $this->stepId;
  }
  
  public function setThumbnail(Thumbnail $thumbnail)
  {
    $this->thumbnail = $thumbnail;
  }
  
  public function getThumbnail()
  {
    return $this->thumbnail;
  }
}


class_alias(Image::class, 'Google_Service_ToolResults_Image');
