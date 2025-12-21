<?php


namespace Google\Service\CloudSearch;

class EmbedClientItem extends \Google\Collection
{
  protected $collection_key = 'type';
  
  public $canonicalId;
  protected $deepLinkDataType = DeepLinkData::class;
  protected $deepLinkDataDataType = '';
  
  public $id;
  protected $provenanceType = Provenance::class;
  protected $provenanceDataType = '';
  
  public $renderId;
  
  public $signature;
  protected $transientDataType = TransientData::class;
  protected $transientDataDataType = '';
  
  public $type;

  
  public function setCanonicalId($canonicalId)
  {
    $this->canonicalId = $canonicalId;
  }
  
  public function getCanonicalId()
  {
    return $this->canonicalId;
  }
  
  public function setDeepLinkData(DeepLinkData $deepLinkData)
  {
    $this->deepLinkData = $deepLinkData;
  }
  
  public function getDeepLinkData()
  {
    return $this->deepLinkData;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setProvenance(Provenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setRenderId($renderId)
  {
    $this->renderId = $renderId;
  }
  
  public function getRenderId()
  {
    return $this->renderId;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
  
  public function setTransientData(TransientData $transientData)
  {
    $this->transientData = $transientData;
  }
  
  public function getTransientData()
  {
    return $this->transientData;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(EmbedClientItem::class, 'Google_Service_CloudSearch_EmbedClientItem');
