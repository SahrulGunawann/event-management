<?php


namespace Google\Service\RealTimeBidding;

class Endpoint extends \Google\Model
{
  
  public const BID_PROTOCOL_BID_PROTOCOL_UNSPECIFIED = 'BID_PROTOCOL_UNSPECIFIED';
  
  public const BID_PROTOCOL_GOOGLE_RTB = 'GOOGLE_RTB';
  
  public const BID_PROTOCOL_OPENRTB_JSON = 'OPENRTB_JSON';
  
  public const BID_PROTOCOL_OPENRTB_PROTOBUF = 'OPENRTB_PROTOBUF';
  
  public const TRADING_LOCATION_TRADING_LOCATION_UNSPECIFIED = 'TRADING_LOCATION_UNSPECIFIED';
  
  public const TRADING_LOCATION_US_WEST = 'US_WEST';
  
  public const TRADING_LOCATION_US_EAST = 'US_EAST';
  
  public const TRADING_LOCATION_EUROPE = 'EUROPE';
  
  public const TRADING_LOCATION_ASIA = 'ASIA';
  
  public $bidProtocol;
  
  public $maximumQps;
  
  public $name;
  
  public $tradingLocation;
  
  public $url;

  
  public function setBidProtocol($bidProtocol)
  {
    $this->bidProtocol = $bidProtocol;
  }
  
  public function getBidProtocol()
  {
    return $this->bidProtocol;
  }
  
  public function setMaximumQps($maximumQps)
  {
    $this->maximumQps = $maximumQps;
  }
  
  public function getMaximumQps()
  {
    return $this->maximumQps;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTradingLocation($tradingLocation)
  {
    $this->tradingLocation = $tradingLocation;
  }
  
  public function getTradingLocation()
  {
    return $this->tradingLocation;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Endpoint::class, 'Google_Service_RealTimeBidding_Endpoint');
