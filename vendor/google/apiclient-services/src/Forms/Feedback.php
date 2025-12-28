<?php


namespace Google\Service\Forms;

class Feedback extends \Google\Collection
{
  protected $collection_key = 'material';
  protected $materialType = ExtraMaterial::class;
  protected $materialDataType = 'array';
  
  public $text;

  
  public function setMaterial($material)
  {
    $this->material = $material;
  }
  
  public function getMaterial()
  {
    return $this->material;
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


class_alias(Feedback::class, 'Google_Service_Forms_Feedback');
