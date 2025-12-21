<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentPageImage extends \Google\Model
{
  
  public $content;
  
  public $height;
  
  public $mimeType;
  
  public $width;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentPageImage::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentPageImage');
