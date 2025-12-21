<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsTemplatesAplosSeriesListData extends \Google\Collection
{
  protected $collection_key = 'series';
  protected $seriesType = EnterpriseCrmCardsTemplatesAplosSeriesListDataSeries::class;
  protected $seriesDataType = 'array';
  public $series;

  
  public function setSeries($series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
}


class_alias(EnterpriseCrmCardsTemplatesAplosSeriesListData::class, 'Google_Service_Integrations_EnterpriseCrmCardsTemplatesAplosSeriesListData');
