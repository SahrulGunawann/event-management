<?php


namespace Google\Service\PeopleService;

class Membership extends \Google\Model
{
  protected $contactGroupMembershipType = ContactGroupMembership::class;
  protected $contactGroupMembershipDataType = '';
  protected $domainMembershipType = DomainMembership::class;
  protected $domainMembershipDataType = '';
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';

  
  public function setContactGroupMembership(ContactGroupMembership $contactGroupMembership)
  {
    $this->contactGroupMembership = $contactGroupMembership;
  }
  
  public function getContactGroupMembership()
  {
    return $this->contactGroupMembership;
  }
  
  public function setDomainMembership(DomainMembership $domainMembership)
  {
    $this->domainMembership = $domainMembership;
  }
  
  public function getDomainMembership()
  {
    return $this->domainMembership;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(Membership::class, 'Google_Service_PeopleService_Membership');
