<?php


namespace Google\Service\AndroidEnterprise;

class StorePage extends \Google\Collection
{
  protected $collection_key = 'name';
  
  public $id;
  
  public $link;
  protected $nameType = LocalizedText::class;
  protected $nameDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(StorePage::class, 'Google_Service_AndroidEnterprise_StorePage');
