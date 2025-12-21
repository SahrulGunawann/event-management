<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsTemplatesAplosSeriesListDataSeries extends \Google\Model
{
  protected $dataType = EnterpriseCrmCardsTemplatesAplosSeriesData::class;
  protected $dataDataType = '';
  public $data;
  
  public $name;

  
  public function setData(EnterpriseCrmCardsTemplatesAplosSeriesData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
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


class_alias(EnterpriseCrmCardsTemplatesAplosSeriesListDataSeries::class, 'Google_Service_Integrations_EnterpriseCrmCardsTemplatesAplosSeriesListDataSeries');
