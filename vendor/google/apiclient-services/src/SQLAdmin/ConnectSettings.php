<?php


namespace Google\Service\SQLAdmin;

class ConnectSettings extends \Google\Collection
{
  
  public const BACKEND_TYPE_SQL_BACKEND_TYPE_UNSPECIFIED = 'SQL_BACKEND_TYPE_UNSPECIFIED';
  
  public const BACKEND_TYPE_FIRST_GEN = 'FIRST_GEN';
  
  public const BACKEND_TYPE_SECOND_GEN = 'SECOND_GEN';
  
  public const BACKEND_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const DATABASE_VERSION_SQL_DATABASE_VERSION_UNSPECIFIED = 'SQL_DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_MYSQL_5_1 = 'MYSQL_5_1';
  
  public const DATABASE_VERSION_MYSQL_5_5 = 'MYSQL_5_5';
  
  public const DATABASE_VERSION_MYSQL_5_6 = 'MYSQL_5_6';
  
  public const DATABASE_VERSION_MYSQL_5_7 = 'MYSQL_5_7';
  
  public const DATABASE_VERSION_MYSQL_8_0 = 'MYSQL_8_0';
  
  public const DATABASE_VERSION_MYSQL_8_0_18 = 'MYSQL_8_0_18';
  
  public const DATABASE_VERSION_MYSQL_8_0_26 = 'MYSQL_8_0_26';
  
  public const DATABASE_VERSION_MYSQL_8_0_27 = 'MYSQL_8_0_27';
  
  public const DATABASE_VERSION_MYSQL_8_0_28 = 'MYSQL_8_0_28';
  
  public const DATABASE_VERSION_MYSQL_8_0_29 = 'MYSQL_8_0_29';
  
  public const DATABASE_VERSION_MYSQL_8_0_30 = 'MYSQL_8_0_30';
  
  public const DATABASE_VERSION_MYSQL_8_0_31 = 'MYSQL_8_0_31';
  
  public const DATABASE_VERSION_MYSQL_8_0_32 = 'MYSQL_8_0_32';
  
  public const DATABASE_VERSION_MYSQL_8_0_33 = 'MYSQL_8_0_33';
  
  public const DATABASE_VERSION_MYSQL_8_0_34 = 'MYSQL_8_0_34';
  
  public const DATABASE_VERSION_MYSQL_8_0_35 = 'MYSQL_8_0_35';
  
  public const DATABASE_VERSION_MYSQL_8_0_36 = 'MYSQL_8_0_36';
  
  public const DATABASE_VERSION_MYSQL_8_0_37 = 'MYSQL_8_0_37';
  
  public const DATABASE_VERSION_MYSQL_8_0_39 = 'MYSQL_8_0_39';
  
  public const DATABASE_VERSION_MYSQL_8_0_40 = 'MYSQL_8_0_40';
  
  public const DATABASE_VERSION_MYSQL_8_0_41 = 'MYSQL_8_0_41';
  
  public const DATABASE_VERSION_MYSQL_8_0_42 = 'MYSQL_8_0_42';
  
  public const DATABASE_VERSION_MYSQL_8_0_43 = 'MYSQL_8_0_43';
  
  public const DATABASE_VERSION_MYSQL_8_0_44 = 'MYSQL_8_0_44';
  
  public const DATABASE_VERSION_MYSQL_8_0_45 = 'MYSQL_8_0_45';
  
  public const DATABASE_VERSION_MYSQL_8_0_46 = 'MYSQL_8_0_46';
  
  public const DATABASE_VERSION_MYSQL_8_4 = 'MYSQL_8_4';
  
  public const DATABASE_VERSION_SQLSERVER_2017_STANDARD = 'SQLSERVER_2017_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2017_ENTERPRISE = 'SQLSERVER_2017_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2017_EXPRESS = 'SQLSERVER_2017_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2017_WEB = 'SQLSERVER_2017_WEB';
  
  public const DATABASE_VERSION_POSTGRES_9_6 = 'POSTGRES_9_6';
  
  public const DATABASE_VERSION_POSTGRES_10 = 'POSTGRES_10';
  
  public const DATABASE_VERSION_POSTGRES_11 = 'POSTGRES_11';
  
  public const DATABASE_VERSION_POSTGRES_12 = 'POSTGRES_12';
  
  public const DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const DATABASE_VERSION_POSTGRES_18 = 'POSTGRES_18';
  
  public const DATABASE_VERSION_SQLSERVER_2019_STANDARD = 'SQLSERVER_2019_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2019_ENTERPRISE = 'SQLSERVER_2019_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2019_EXPRESS = 'SQLSERVER_2019_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2019_WEB = 'SQLSERVER_2019_WEB';
  
  public const DATABASE_VERSION_SQLSERVER_2022_STANDARD = 'SQLSERVER_2022_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2022_ENTERPRISE = 'SQLSERVER_2022_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2022_EXPRESS = 'SQLSERVER_2022_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2022_WEB = 'SQLSERVER_2022_WEB';
  
  public const SERVER_CA_MODE_CA_MODE_UNSPECIFIED = 'CA_MODE_UNSPECIFIED';
  
  public const SERVER_CA_MODE_GOOGLE_MANAGED_INTERNAL_CA = 'GOOGLE_MANAGED_INTERNAL_CA';
  
  public const SERVER_CA_MODE_GOOGLE_MANAGED_CAS_CA = 'GOOGLE_MANAGED_CAS_CA';
  
  public const SERVER_CA_MODE_CUSTOMER_MANAGED_CAS_CA = 'CUSTOMER_MANAGED_CAS_CA';
  protected $collection_key = 'nodes';
  
  public $backendType;
  
  public $customSubjectAlternativeNames;
  
  public $databaseVersion;
  
  public $dnsName;
  protected $dnsNamesType = DnsNameMapping::class;
  protected $dnsNamesDataType = 'array';
  protected $ipAddressesType = IpMapping::class;
  protected $ipAddressesDataType = 'array';
  
  public $kind;
  
  public $mdxProtocolSupport;
  
  public $nodeCount;
  protected $nodesType = ConnectPoolNodeConfig::class;
  protected $nodesDataType = 'array';
  
  public $pscEnabled;
  
  public $region;
  protected $serverCaCertType = SslCert::class;
  protected $serverCaCertDataType = '';
  
  public $serverCaMode;

  
  public function setBackendType($backendType)
  {
    $this->backendType = $backendType;
  }
  
  public function getBackendType()
  {
    return $this->backendType;
  }
  
  public function setCustomSubjectAlternativeNames($customSubjectAlternativeNames)
  {
    $this->customSubjectAlternativeNames = $customSubjectAlternativeNames;
  }
  
  public function getCustomSubjectAlternativeNames()
  {
    return $this->customSubjectAlternativeNames;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setDnsName($dnsName)
  {
    $this->dnsName = $dnsName;
  }
  
  public function getDnsName()
  {
    return $this->dnsName;
  }
  
  public function setDnsNames($dnsNames)
  {
    $this->dnsNames = $dnsNames;
  }
  
  public function getDnsNames()
  {
    return $this->dnsNames;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMdxProtocolSupport($mdxProtocolSupport)
  {
    $this->mdxProtocolSupport = $mdxProtocolSupport;
  }
  
  public function getMdxProtocolSupport()
  {
    return $this->mdxProtocolSupport;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setPscEnabled($pscEnabled)
  {
    $this->pscEnabled = $pscEnabled;
  }
  
  public function getPscEnabled()
  {
    return $this->pscEnabled;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setServerCaCert(SslCert $serverCaCert)
  {
    $this->serverCaCert = $serverCaCert;
  }
  
  public function getServerCaCert()
  {
    return $this->serverCaCert;
  }
  
  public function setServerCaMode($serverCaMode)
  {
    $this->serverCaMode = $serverCaMode;
  }
  
  public function getServerCaMode()
  {
    return $this->serverCaMode;
  }
}


class_alias(ConnectSettings::class, 'Google_Service_SQLAdmin_ConnectSettings');
