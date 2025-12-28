<?php


namespace Google\Service\CloudRun;

class RevisionTemplate extends \Google\Model
{
  protected $metadataType = ObjectMeta::class;
  protected $metadataDataType = '';
  protected $specType = RevisionSpec::class;
  protected $specDataType = '';

  
  public function setMetadata(ObjectMeta $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSpec(RevisionSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(RevisionTemplate::class, 'Google_Service_CloudRun_RevisionTemplate');
