<?php


namespace Google\Service\YouTube;

class ChannelConversionPings extends \Google\Collection
{
  protected $collection_key = 'pings';
  protected $pingsType = ChannelConversionPing::class;
  protected $pingsDataType = 'array';

  
  public function setPings($pings)
  {
    $this->pings = $pings;
  }
  
  public function getPings()
  {
    return $this->pings;
  }
}


class_alias(ChannelConversionPings::class, 'Google_Service_YouTube_ChannelConversionPings');
