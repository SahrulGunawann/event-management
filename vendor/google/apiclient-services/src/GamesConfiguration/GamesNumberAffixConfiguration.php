<?php


namespace Google\Service\GamesConfiguration;

class GamesNumberAffixConfiguration extends \Google\Model
{
  protected $fewType = LocalizedStringBundle::class;
  protected $fewDataType = '';
  protected $manyType = LocalizedStringBundle::class;
  protected $manyDataType = '';
  protected $oneType = LocalizedStringBundle::class;
  protected $oneDataType = '';
  protected $otherType = LocalizedStringBundle::class;
  protected $otherDataType = '';
  protected $twoType = LocalizedStringBundle::class;
  protected $twoDataType = '';
  protected $zeroType = LocalizedStringBundle::class;
  protected $zeroDataType = '';

  
  public function setFew(LocalizedStringBundle $few)
  {
    $this->few = $few;
  }
  
  public function getFew()
  {
    return $this->few;
  }
  
  public function setMany(LocalizedStringBundle $many)
  {
    $this->many = $many;
  }
  
  public function getMany()
  {
    return $this->many;
  }
  
  public function setOne(LocalizedStringBundle $one)
  {
    $this->one = $one;
  }
  
  public function getOne()
  {
    return $this->one;
  }
  
  public function setOther(LocalizedStringBundle $other)
  {
    $this->other = $other;
  }
  
  public function getOther()
  {
    return $this->other;
  }
  
  public function setTwo(LocalizedStringBundle $two)
  {
    $this->two = $two;
  }
  
  public function getTwo()
  {
    return $this->two;
  }
  
  public function setZero(LocalizedStringBundle $zero)
  {
    $this->zero = $zero;
  }
  
  public function getZero()
  {
    return $this->zero;
  }
}


class_alias(GamesNumberAffixConfiguration::class, 'Google_Service_GamesConfiguration_GamesNumberAffixConfiguration');
