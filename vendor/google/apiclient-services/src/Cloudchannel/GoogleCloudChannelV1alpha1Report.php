<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1Report extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = GoogleCloudChannelV1alpha1Column::class;
  protected $columnsDataType = 'array';
  
  public $description;
  
  public $displayName;
  
  public $name;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(GoogleCloudChannelV1alpha1Report::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1Report');
