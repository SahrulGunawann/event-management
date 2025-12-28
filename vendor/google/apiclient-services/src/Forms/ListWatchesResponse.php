<?php


namespace Google\Service\Forms;

class ListWatchesResponse extends \Google\Collection
{
  protected $collection_key = 'watches';
  protected $watchesType = Watch::class;
  protected $watchesDataType = 'array';

  
  public function setWatches($watches)
  {
    $this->watches = $watches;
  }
  
  public function getWatches()
  {
    return $this->watches;
  }
}


class_alias(ListWatchesResponse::class, 'Google_Service_Forms_ListWatchesResponse');
