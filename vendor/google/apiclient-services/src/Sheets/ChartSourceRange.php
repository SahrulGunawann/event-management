<?php


namespace Google\Service\Sheets;

class ChartSourceRange extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $sourcesType = GridRange::class;
  protected $sourcesDataType = 'array';

  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(ChartSourceRange::class, 'Google_Service_Sheets_ChartSourceRange');
