<?php


namespace Google\Service\YouTube;

class MemberSnippet extends \Google\Model
{
  
  public $creatorChannelId;
  protected $memberDetailsType = ChannelProfileDetails::class;
  protected $memberDetailsDataType = '';
  protected $membershipsDetailsType = MembershipsDetails::class;
  protected $membershipsDetailsDataType = '';

  
  public function setCreatorChannelId($creatorChannelId)
  {
    $this->creatorChannelId = $creatorChannelId;
  }
  
  public function getCreatorChannelId()
  {
    return $this->creatorChannelId;
  }
  
  public function setMemberDetails(ChannelProfileDetails $memberDetails)
  {
    $this->memberDetails = $memberDetails;
  }
  
  public function getMemberDetails()
  {
    return $this->memberDetails;
  }
  
  public function setMembershipsDetails(MembershipsDetails $membershipsDetails)
  {
    $this->membershipsDetails = $membershipsDetails;
  }
  
  public function getMembershipsDetails()
  {
    return $this->membershipsDetails;
  }
}


class_alias(MemberSnippet::class, 'Google_Service_YouTube_MemberSnippet');
