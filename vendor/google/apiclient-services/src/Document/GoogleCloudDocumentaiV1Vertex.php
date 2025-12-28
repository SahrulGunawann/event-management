<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1Vertex extends \Google\Model
{
  
  public $x;
  
  public $y;

  
  public function setX($x)
  {
    $this->x = $x;
  }
  
  public function getX()
  {
    return $this->x;
  }
  
  public function setY($y)
  {
    $this->y = $y;
  }
  
  public function getY()
  {
    return $this->y;
  }
}


class_alias(GoogleCloudDocumentaiV1Vertex::class, 'Google_Service_Document_GoogleCloudDocumentaiV1Vertex');
