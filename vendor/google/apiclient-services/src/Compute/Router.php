<?php


namespace Google\Service\Compute;

class Router extends \Google\Collection
{
  protected $collection_key = 'nats';
  protected $bgpType = RouterBgp::class;
  protected $bgpDataType = '';
  protected $bgpPeersType = RouterBgpPeer::class;
  protected $bgpPeersDataType = 'array';
  
  public $creationTimestamp;
  
  public $description;
  
  public $encryptedInterconnectRouter;
  
  public $id;
  protected $interfacesType = RouterInterface::class;
  protected $interfacesDataType = 'array';
  
  public $kind;
  protected $md5AuthenticationKeysType = RouterMd5AuthenticationKey::class;
  protected $md5AuthenticationKeysDataType = 'array';
  
  public $name;
  protected $natsType = RouterNat::class;
  protected $natsDataType = 'array';
  
  public $network;
  protected $paramsType = RouterParams::class;
  protected $paramsDataType = '';
  
  public $region;
  
  public $selfLink;

  
  public function setBgp(RouterBgp $bgp)
  {
    $this->bgp = $bgp;
  }
  
  public function getBgp()
  {
    return $this->bgp;
  }
  
  public function setBgpPeers($bgpPeers)
  {
    $this->bgpPeers = $bgpPeers;
  }
  
  public function getBgpPeers()
  {
    return $this->bgpPeers;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryptedInterconnectRouter($encryptedInterconnectRouter)
  {
    $this->encryptedInterconnectRouter = $encryptedInterconnectRouter;
  }
  
  public function getEncryptedInterconnectRouter()
  {
    return $this->encryptedInterconnectRouter;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInterfaces($interfaces)
  {
    $this->interfaces = $interfaces;
  }
  
  public function getInterfaces()
  {
    return $this->interfaces;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMd5AuthenticationKeys($md5AuthenticationKeys)
  {
    $this->md5AuthenticationKeys = $md5AuthenticationKeys;
  }
  
  public function getMd5AuthenticationKeys()
  {
    return $this->md5AuthenticationKeys;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNats($nats)
  {
    $this->nats = $nats;
  }
  
  public function getNats()
  {
    return $this->nats;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setParams(RouterParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(Router::class, 'Google_Service_Compute_Router');
