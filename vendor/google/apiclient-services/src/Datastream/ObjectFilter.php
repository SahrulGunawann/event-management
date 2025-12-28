<?php


namespace Google\Service\Datastream;

class ObjectFilter extends \Google\Model
{
  protected $sourceObjectIdentifierType = SourceObjectIdentifier::class;
  protected $sourceObjectIdentifierDataType = '';

  
  public function setSourceObjectIdentifier(SourceObjectIdentifier $sourceObjectIdentifier)
  {
    $this->sourceObjectIdentifier = $sourceObjectIdentifier;
  }
  
  public function getSourceObjectIdentifier()
  {
    return $this->sourceObjectIdentifier;
  }
}


class_alias(ObjectFilter::class, 'Google_Service_Datastream_ObjectFilter');
