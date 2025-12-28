<?php


namespace Google\Service\DisplayVideo;

class ExchangeConfig extends \Google\Collection
{
  protected $collection_key = 'enabledExchanges';
  protected $enabledExchangesType = ExchangeConfigEnabledExchange::class;
  protected $enabledExchangesDataType = 'array';

  
  public function setEnabledExchanges($enabledExchanges)
  {
    $this->enabledExchanges = $enabledExchanges;
  }
  
  public function getEnabledExchanges()
  {
    return $this->enabledExchanges;
  }
}


class_alias(ExchangeConfig::class, 'Google_Service_DisplayVideo_ExchangeConfig');
