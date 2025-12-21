<?php


namespace Google\Service\CloudSearch;

class PrincipalProto extends \Google\Model
{
  protected $allAuthenticatedUsersType = AllAuthenticatedUsersProto::class;
  protected $allAuthenticatedUsersDataType = '';
  protected $capTokenHolderType = CapTokenHolderProto::class;
  protected $capTokenHolderDataType = '';
  protected $chatType = ChatProto::class;
  protected $chatDataType = '';
  protected $circleType = CircleProto::class;
  protected $circleDataType = '';
  protected $cloudPrincipalType = CloudPrincipalProto::class;
  protected $cloudPrincipalDataType = '';
  protected $contactGroupType = ContactGroupProto::class;
  protected $contactGroupDataType = '';
  protected $emailOwnerType = EmailOwnerProto::class;
  protected $emailOwnerDataType = '';
  protected $eventType = EventProto::class;
  protected $eventDataType = '';
  protected $gaiaGroupType = GaiaGroupProto::class;
  protected $gaiaGroupDataType = '';
  protected $gaiaUserType = GaiaUserProto::class;
  protected $gaiaUserDataType = '';
  protected $hostType = HostProto::class;
  protected $hostDataType = '';
  protected $ldapGroupType = LdapGroupProto::class;
  protected $ldapGroupDataType = '';
  protected $ldapUserType = LdapUserProto::class;
  protected $ldapUserDataType = '';
  protected $mdbGroupType = MdbGroupProto::class;
  protected $mdbGroupDataType = '';
  protected $mdbUserType = MdbUserProto::class;
  protected $mdbUserDataType = '';
  protected $oauthConsumerType = OAuthConsumerProto::class;
  protected $oauthConsumerDataType = '';
  protected $postiniUserType = PostiniUserProto::class;
  protected $postiniUserDataType = '';
  protected $rbacRoleType = RbacRoleProto::class;
  protected $rbacRoleDataType = '';
  protected $rbacSubjectType = RbacSubjectProto::class;
  protected $rbacSubjectDataType = '';
  protected $resourceRoleType = ResourceRoleProto::class;
  protected $resourceRoleDataType = '';
  
  public $scope;
  protected $signingKeyPossessorType = SigningKeyPossessorProto::class;
  protected $signingKeyPossessorDataType = '';
  protected $simpleSecretHolderType = SimpleSecretHolderProto::class;
  protected $simpleSecretHolderDataType = '';
  protected $socialGraphNodeType = SocialGraphNodeProto::class;
  protected $socialGraphNodeDataType = '';
  protected $squareType = SquareProto::class;
  protected $squareDataType = '';
  protected $youtubeUserType = YoutubeUserProto::class;
  protected $youtubeUserDataType = '';
  protected $zwiebackSessionType = ZwiebackSessionProto::class;
  protected $zwiebackSessionDataType = '';

  
  public function setAllAuthenticatedUsers(AllAuthenticatedUsersProto $allAuthenticatedUsers)
  {
    $this->allAuthenticatedUsers = $allAuthenticatedUsers;
  }
  
  public function getAllAuthenticatedUsers()
  {
    return $this->allAuthenticatedUsers;
  }
  
  public function setCapTokenHolder(CapTokenHolderProto $capTokenHolder)
  {
    $this->capTokenHolder = $capTokenHolder;
  }
  
  public function getCapTokenHolder()
  {
    return $this->capTokenHolder;
  }
  
  public function setChat(ChatProto $chat)
  {
    $this->chat = $chat;
  }
  
  public function getChat()
  {
    return $this->chat;
  }
  
  public function setCircle(CircleProto $circle)
  {
    $this->circle = $circle;
  }
  
  public function getCircle()
  {
    return $this->circle;
  }
  
  public function setCloudPrincipal(CloudPrincipalProto $cloudPrincipal)
  {
    $this->cloudPrincipal = $cloudPrincipal;
  }
  
  public function getCloudPrincipal()
  {
    return $this->cloudPrincipal;
  }
  
  public function setContactGroup(ContactGroupProto $contactGroup)
  {
    $this->contactGroup = $contactGroup;
  }
  
  public function getContactGroup()
  {
    return $this->contactGroup;
  }
  
  public function setEmailOwner(EmailOwnerProto $emailOwner)
  {
    $this->emailOwner = $emailOwner;
  }
  
  public function getEmailOwner()
  {
    return $this->emailOwner;
  }
  
  public function setEvent(EventProto $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setGaiaGroup(GaiaGroupProto $gaiaGroup)
  {
    $this->gaiaGroup = $gaiaGroup;
  }
  
  public function getGaiaGroup()
  {
    return $this->gaiaGroup;
  }
  
  public function setGaiaUser(GaiaUserProto $gaiaUser)
  {
    $this->gaiaUser = $gaiaUser;
  }
  
  public function getGaiaUser()
  {
    return $this->gaiaUser;
  }
  
  public function setHost(HostProto $host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setLdapGroup(LdapGroupProto $ldapGroup)
  {
    $this->ldapGroup = $ldapGroup;
  }
  
  public function getLdapGroup()
  {
    return $this->ldapGroup;
  }
  
  public function setLdapUser(LdapUserProto $ldapUser)
  {
    $this->ldapUser = $ldapUser;
  }
  
  public function getLdapUser()
  {
    return $this->ldapUser;
  }
  
  public function setMdbGroup(MdbGroupProto $mdbGroup)
  {
    $this->mdbGroup = $mdbGroup;
  }
  
  public function getMdbGroup()
  {
    return $this->mdbGroup;
  }
  
  public function setMdbUser(MdbUserProto $mdbUser)
  {
    $this->mdbUser = $mdbUser;
  }
  
  public function getMdbUser()
  {
    return $this->mdbUser;
  }
  
  public function setOauthConsumer(OAuthConsumerProto $oauthConsumer)
  {
    $this->oauthConsumer = $oauthConsumer;
  }
  
  public function getOauthConsumer()
  {
    return $this->oauthConsumer;
  }
  
  public function setPostiniUser(PostiniUserProto $postiniUser)
  {
    $this->postiniUser = $postiniUser;
  }
  
  public function getPostiniUser()
  {
    return $this->postiniUser;
  }
  
  public function setRbacRole(RbacRoleProto $rbacRole)
  {
    $this->rbacRole = $rbacRole;
  }
  
  public function getRbacRole()
  {
    return $this->rbacRole;
  }
  
  public function setRbacSubject(RbacSubjectProto $rbacSubject)
  {
    $this->rbacSubject = $rbacSubject;
  }
  
  public function getRbacSubject()
  {
    return $this->rbacSubject;
  }
  
  public function setResourceRole(ResourceRoleProto $resourceRole)
  {
    $this->resourceRole = $resourceRole;
  }
  
  public function getResourceRole()
  {
    return $this->resourceRole;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSigningKeyPossessor(SigningKeyPossessorProto $signingKeyPossessor)
  {
    $this->signingKeyPossessor = $signingKeyPossessor;
  }
  
  public function getSigningKeyPossessor()
  {
    return $this->signingKeyPossessor;
  }
  
  public function setSimpleSecretHolder(SimpleSecretHolderProto $simpleSecretHolder)
  {
    $this->simpleSecretHolder = $simpleSecretHolder;
  }
  
  public function getSimpleSecretHolder()
  {
    return $this->simpleSecretHolder;
  }
  
  public function setSocialGraphNode(SocialGraphNodeProto $socialGraphNode)
  {
    $this->socialGraphNode = $socialGraphNode;
  }
  
  public function getSocialGraphNode()
  {
    return $this->socialGraphNode;
  }
  
  public function setSquare(SquareProto $square)
  {
    $this->square = $square;
  }
  
  public function getSquare()
  {
    return $this->square;
  }
  
  public function setYoutubeUser(YoutubeUserProto $youtubeUser)
  {
    $this->youtubeUser = $youtubeUser;
  }
  
  public function getYoutubeUser()
  {
    return $this->youtubeUser;
  }
  
  public function setZwiebackSession(ZwiebackSessionProto $zwiebackSession)
  {
    $this->zwiebackSession = $zwiebackSession;
  }
  
  public function getZwiebackSession()
  {
    return $this->zwiebackSession;
  }
}


class_alias(PrincipalProto::class, 'Google_Service_CloudSearch_PrincipalProto');
