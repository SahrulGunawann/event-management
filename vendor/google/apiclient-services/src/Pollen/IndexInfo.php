<?php


namespace Google\Service\Pollen;

class IndexInfo extends \Google\Model
{
  
  public const CODE_INDEX_UNSPECIFIED = 'INDEX_UNSPECIFIED';
  
  public const CODE_UPI = 'UPI';
  
  public $category;
  
  public $code;
  protected $colorType = Color::class;
  protected $colorDataType = '';
  
  public $displayName;
  
  public $indexDescription;
  
  public $value;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIndexDescription($indexDescription)
  {
    $this->indexDescription = $indexDescription;
  }
  
  public function getIndexDescription()
  {
    return $this->indexDescription;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(IndexInfo::class, 'Google_Service_Pollen_IndexInfo');
