<?php

// This file is auto-generated and is for apps only. Bundles SHOULD NOT rely on its content.

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\Component\Config\Loader\ParamConfigurator as Param;

/**
 * This class provides array-shapes for configuring the services and bundles of an application.
 *
 * Services declared with the config() method below are autowired and autoconfigured by default.
 *
 * This is for apps only. Bundles SHOULD NOT use it.
 *
 * Example:
 *
 *     ```php
 *     // config/services.php
 *     namespace Symfony\Component\DependencyInjection\Loader\Configurator;
 *
 *     return App::config([
 *         'services' => [
 *             'App\\' => [
 *                 'resource' => '../src/',
 *             ],
 *         ],
 *     ]);
 *     ```
 *
 * @psalm-type ImportsConfig = list<string|array{
 *     resource: string,
 *     type?: string|null,
 *     ignore_errors?: bool|'not_found',
 * }>
 * @psalm-type ParametersConfig = array<string, scalar|\UnitEnum|array<scalar|\UnitEnum|array<mixed>|Param|null>|Param|null>
 * @psalm-type ArgumentsType = list<mixed>|array<string, mixed>
 * @psalm-type CallType = array<string, ArgumentsType>|array{0:string, 1?:ArgumentsType, 2?:bool}|array{method:string, arguments?:ArgumentsType, returns_clone?:bool}
 * @psalm-type TagsType = list<string|array<string, array<string, mixed>>> // arrays inside the list must have only one element, with the tag name as the key
 * @psalm-type CallbackType = string|array{0:string|ReferenceConfigurator,1:string}|\Closure|ReferenceConfigurator|ExpressionConfigurator
 * @psalm-type DeprecationType = array{package: string, version: string, message?: string}
 * @psalm-type DefaultsType = array{
 *     public?: bool,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     autowire?: bool,
 *     autoconfigure?: bool,
 *     bind?: array<string, mixed>,
 * }
 * @psalm-type InstanceofType = array{
 *     shared?: bool,
 *     lazy?: bool|string,
 *     public?: bool,
 *     factory?: CallbackType,
 *     properties?: array<string, mixed>,
 *     configurator?: CallbackType,
 *     calls?: list<CallType>,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     autowire?: bool,
 *     bind?: array<string, mixed>,
 *     constructor?: string,
 * }
 * @psalm-type DefinitionType = array{
 *     class?: string,
 *     file?: string,
 *     parent?: string,
 *     shared?: bool,
 *     synthetic?: bool,
 *     lazy?: bool|string,
 *     public?: bool,
 *     abstract?: bool,
 *     deprecated?: DeprecationType,
 *     factory?: CallbackType,
 *     configurator?: CallbackType,
 *     arguments?: ArgumentsType,
 *     properties?: array<string, mixed>,
 *     calls?: list<CallType>,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     decorates?: string,
 *     decorates_tag?: string,
 *     decoration_within?: string|list<string>,
 *     decoration_around?: string|list<string>,
 *     decoration_inner_name?: string,
 *     decoration_priority?: int,
 *     decoration_on_invalid?: 'exception'|'ignore'|null,
 *     autowire?: bool,
 *     autoconfigure?: bool,
 *     bind?: array<string, mixed>,
 *     constructor?: string,
 *     from_callable?: CallbackType,
 * }
 * @psalm-type AliasType = string|array{
 *     alias: string,
 *     public?: bool,
 *     deprecated?: DeprecationType,
 * }
 * @psalm-type PrototypeType = array{
 *     resource: string,
 *     namespace?: string,
 *     exclude?: string|list<string>,
 *     parent?: string,
 *     shared?: bool,
 *     lazy?: bool|string,
 *     public?: bool,
 *     abstract?: bool,
 *     deprecated?: DeprecationType,
 *     factory?: CallbackType,
 *     arguments?: ArgumentsType,
 *     properties?: array<string, mixed>,
 *     configurator?: CallbackType,
 *     calls?: list<CallType>,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     autowire?: bool,
 *     autoconfigure?: bool,
 *     bind?: array<string, mixed>,
 *     constructor?: string,
 * }
 * @psalm-type StackType = array{
 *     stack: list<DefinitionType|AliasType|PrototypeType|array<class-string, ArgumentsType|null>>,
 *     public?: bool,
 *     deprecated?: DeprecationType,
 *     decorates?: string,
 *     decorates_tag?: string,
 *     decoration_within?: string|list<string>,
 *     decoration_around?: string|list<string>,
 *     decoration_inner_name?: string,
 *     decoration_priority?: int,
 *     decoration_on_invalid?: 'exception'|'ignore'|null,
 * }
 * @psalm-type ServicesConfig = array{
 *     _defaults?: DefaultsType,
 *     _instanceof?: array<class-string, InstanceofType>,
 *     ...<string, DefinitionType|AliasType|PrototypeType|StackType|ArgumentsType|null>
 * }
 * @psalm-type ExtensionType = array<mixed>|scalar|\UnitEnum|Param|null
 * @psalm-type RouterConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: false
 *     resource?: scalar|Param|null, // Default: null
 *     type?: scalar|Param|null,
 *     default_uri?: scalar|Param|null, // The default URI used to generate URLs in a non-HTTP context. // Default: null
 *     http_port?: scalar|Param|null, // Default: 80
 *     https_port?: scalar|Param|null, // Default: 443
 *     strict_requirements?: scalar|Param|null, // Set to true to throw an exception when a parameter does not match the requirements. Set to false to disable exceptions when a parameter does not match the requirements (and return null instead). Set to null to disable parameter checks against requirements. Defaults to true in debug mode and to null otherwise.
 *     utf8?: bool|Param, // Resolved at compile time // Default: true
 * }
 * @psalm-type CacheConfig = array{
 *     prefix_seed?: scalar|Param|null, // Used to namespace cache keys when using several apps with the same shared backend. // Resolved at compile time // Default: "_%kernel.project_dir%.%kernel.container_class%"
 *     app?: scalar|Param|null, // App related cache pools configuration. Cannot be combined with "default_provider". // Resolved at compile time // Default: "cache.adapter.filesystem"
 *     system?: scalar|Param|null, // System related cache pools configuration. // Resolved at compile time // Default: "cache.adapter.system"
 *     directory?: scalar|Param|null, // Default: "%kernel.share_dir%/pools/app"
 *     default_provider?: scalar|Param|null, // DSN of the backend to use for "cache.app"; the adapter is deduced from it. Replaces "app", which cannot be set alongside it.
 *     default_psr6_provider?: scalar|Param|null,
 *     default_redis_provider?: scalar|Param|null, // Default: "redis://localhost"
 *     default_valkey_provider?: scalar|Param|null, // Default: "valkey://localhost"
 *     default_memcached_provider?: scalar|Param|null, // Default: "memcached://localhost"
 *     default_doctrine_dbal_provider?: scalar|Param|null, // Default: "database_connection"
 *     default_pdo_provider?: scalar|Param|null, // Default: null
 *     default_mongodb_provider?: scalar|Param|null, // Default: "mongodb://localhost/app"
 *     pools?: array<string, array{ // Default: []
 *         adapters?: Param|string|list<scalar|Param|null>,
 *         tags?: scalar|Param|null, // Resolved at compile time // Default: null
 *         public?: bool|Param, // Resolved at compile time // Default: false
 *         default_lifetime?: scalar|Param|null, // Default lifetime of the pool.
 *         provider?: scalar|Param|null, // Overwrite the setting from the default provider for this adapter.
 *         early_expiration_message_bus?: scalar|Param|null, // Resolved at compile time
 *         clearer?: scalar|Param|null, // Resolved at compile time
 *         marshaller?: scalar|Param|null, // The marshaller service to use for this pool. // Resolved at compile time
 *     }>,
 * }
 * @psalm-type AssetConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     strict_mode?: bool|Param, // Throw an exception if an entry is missing from the manifest.json. // Resolved at compile time // Default: false
 *     version_strategy?: scalar|Param|null, // Resolved at compile time // Default: null
 *     version?: scalar|Param|null, // Default: null
 *     version_format?: scalar|Param|null, // Default: "%%s?%%s"
 *     json_manifest_path?: scalar|Param|null, // Default: null
 *     base_path?: scalar|Param|null, // Default: ""
 *     base_urls?: Param|string|list<scalar|Param|null>,
 *     packages?: array<string, array{ // Default: []
 *         strict_mode?: bool|Param, // Throw an exception if an entry is missing from the manifest.json. // Resolved at compile time // Default: false
 *         version_strategy?: scalar|Param|null, // Resolved at compile time // Default: null
 *         version?: scalar|Param|null,
 *         version_format?: scalar|Param|null, // Default: null
 *         json_manifest_path?: scalar|Param|null, // Default: null
 *         base_path?: scalar|Param|null, // Default: ""
 *         base_urls?: Param|string|list<scalar|Param|null>,
 *     }>,
 * }
 * @psalm-type SerializerConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     enable_attributes?: bool|Param, // Resolved at compile time // Default: true
 *     name_converter?: scalar|Param|null, // Resolved at compile time
 *     circular_reference_handler?: scalar|Param|null, // Resolved at compile time
 *     max_depth_handler?: scalar|Param|null, // Resolved at compile time
 *     mapping?: array{
 *         paths?: list<scalar|Param|null>,
 *     },
 *     default_context?: array<string, mixed>,
 *     named_serializers?: array<string, array{ // Default: []
 *         name_converter?: scalar|Param|null, // Resolved at compile time
 *         default_context?: array<string, mixed>,
 *         include_built_in_normalizers?: bool|Param, // Whether to include the built-in normalizers // Resolved at compile time // Default: true
 *         include_built_in_encoders?: bool|Param, // Whether to include the built-in encoders // Resolved at compile time // Default: true
 *     }>,
 * }
 * @psalm-type ValidationConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     enable_attributes?: bool|Param, // Resolved at compile time // Default: true
 *     static_method?: Param|string|list<scalar|Param|null>,
 *     translation_domain?: scalar|Param|null, // Default: "validators"
 *     email_validation_mode?: "html5"|"html5-allow-no-tld"|"strict"|Param, // Default: "html5"
 *     mapping?: array{
 *         paths?: list<scalar|Param|null>,
 *     },
 *     not_compromised_password?: bool|array{
 *         enabled?: bool|Param|null, // When disabled, compromised passwords will be accepted as valid. Defaults to false when "framework.test" is enabled, to true otherwise. // Resolved at compile time // Default: null
 *         endpoint?: scalar|Param|null, // API endpoint for the NotCompromisedPassword Validator. // Default: null
 *     },
 *     disable_translation?: bool|Param, // Resolved at compile time // Default: false
 *     property_metadata_existence_check?: bool|Param, // When enabled, validateProperty() and validatePropertyValue() throw an exception if no metadata is found for the given property. // Resolved at compile time // Default: false
 *     auto_mapping?: array<string, array{ // Default: []
 *         services?: list<scalar|Param|null>,
 *     }>,
 * }
 * @psalm-type TranslationConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     fallbacks?: Param|string|list<scalar|Param|null>,
 *     logging?: bool|Param, // Resolved at compile time // Default: false
 *     formatter?: scalar|Param|null, // Resolved at compile time // Default: "translator.formatter.default"
 *     cache_dir?: scalar|Param|null, // Default: "%kernel.cache_dir%/translations"
 *     default_path?: scalar|Param|null, // The default path used to load translations. // Resolved at compile time // Default: "%kernel.project_dir%/translations"
 *     paths?: list<scalar|Param|null>,
 *     pseudo_localization?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         accents?: bool|Param, // Default: true
 *         expansion_factor?: float|Param, // Default: 1.0
 *         brackets?: bool|Param, // Default: true
 *         parse_html?: bool|Param, // Default: false
 *         localizable_html_attributes?: list<scalar|Param|null>,
 *     },
 *     providers?: array<string, array{ // Default: []
 *         dsn?: scalar|Param|null,
 *         domains?: array<string, scalar|Param|null>,
 *         locales?: list<scalar|Param|null>,
 *     }>,
 *     globals?: array<string, Param|string|array{ // Default: []
 *         value?: mixed,
 *         message?: string|Param,
 *         parameters?: array<string, scalar|Param|null>,
 *         domain?: string|Param,
 *     }>,
 * }
 * @psalm-type LockConfig = Param|bool|string|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     resources?: Param|string|array<string, Param|string|list<mixed>>,
 * }
 * @psalm-type MessengerConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     routing?: array<string, Param|string|list<scalar|Param|null>>,
 *     serializer?: array{
 *         default_serializer?: scalar|Param|null, // Service id to use as the default serializer for the transports. // Resolved at compile time // Default: "messenger.transport.native_php_serializer"
 *         signing_secret?: Param|string|list<scalar|Param|null>,
 *         symfony_serializer?: array{
 *             service?: scalar|Param|null, // Service id of the Symfony serializer behind the messenger.transport.symfony_serializer service, e.g. "serializer.api" for the named serializer "api". // Resolved at compile time // Default: null
 *             format?: scalar|Param|null, // Serialization format for the messenger.transport.symfony_serializer service (which is not the serializer used by default). // Default: "json"
 *             context?: array<string, mixed>,
 *         },
 *     },
 *     transports?: array<string, Param|string|array{ // Default: []
 *         dsn?: scalar|Param|null,
 *         serializer?: scalar|Param|null, // Service id of a custom serializer to use. // Resolved at compile time // Default: null
 *         sign?: bool|Param, // Whether to sign every message sent to this transport with its trust level, and to refuse any message received from it that is unsigned, or signed as unverified when this is not a failure transport. Handlers with the "sign" option require it on the transports their messages come from. // Resolved at compile time // Default: false
 *         claim_check?: array{
 *             cache_pool?: scalar|Param|null, // Service id of the dedicated cache pool used to store claims. Pools declared under "framework.cache.pools" must define a "default_lifetime". // Resolved at compile time
 *             max_size?: int|Param, // Maximum encoded message size in bytes before using a claim check.
 *         },
 *         options?: array<string, mixed>,
 *         failure_transport?: scalar|Param|null, // Transport name to send failed messages to (after all retries have failed). // Resolved at compile time // Default: null
 *         outbox?: scalar|Param|null, // Name or DSN of the transport that stores the messages inside the current database transaction; consume that transport to forward them to this one. A value that is not the name of a configured transport is a DSN, used to create the "orders.outbox" transport for an "orders" transport. // Default: null
 *         inbox?: bool|array{ // Records the handled messages in a database table, in the transaction of their handlers, so that a redelivered message is not handled twice. Needs the "identity_stamps" option and a middleware that runs the handlers in a transaction.
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             connection?: scalar|Param|null, // Name of the Doctrine DBAL connection of that transaction, the default connection when not set. // Resolved at compile time // Default: null
 *             table_name?: scalar|Param|null, // Default: "messenger_inbox"
 *             retention?: int|Param, // Number of seconds a record is kept, which must exceed the time the transport can take to redeliver a message. // Default: 604800
 *         },
 *         retry_strategy?: Param|string|array{
 *             service?: scalar|Param|null, // Service id to override the retry strategy entirely. // Resolved at compile time // Default: null
 *             max_retries?: int|Param, // Default: 3
 *             delay?: int|Param, // Time in ms to delay (or the initial value when multiplier is used). // Default: 1000
 *             multiplier?: float|Param, // If greater than 1, delay will grow exponentially for each retry: this delay = (delay * (multiple ^ retries)). // Default: 2
 *             max_delay?: int|Param, // Max time in ms that a retry should ever be delayed (0 = infinite). // Default: 0
 *             jitter?: float|Param, // Randomness to apply to the delay (between 0 and 1). // Default: 0.1
 *         },
 *         cooldown_strategy?: Param|bool|string|array{ // Stops consuming this transport for a while after its messages fail. With the default strategy, each worker counts its own failures.
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             service?: scalar|Param|null, // Service id to override the cooldown strategy entirely. // Resolved at compile time // Default: null
 *             failure_threshold?: int|Param, // Number of failures in a row that start a cooldown. // Default: 5
 *             delay?: int|Param, // Duration in ms of the first cooldown (or the initial value when multiplier is used). // Default: 1000
 *             multiplier?: float|Param, // If greater than 1, the cooldown will grow exponentially for each further failure in a row: this delay = (delay * (multiplier ^ (failures - failure_threshold))). // Default: 2
 *             max_delay?: int|Param, // Max duration in ms of a cooldown (0 = infinite). // Default: 60000
 *             jitter?: float|Param, // Randomness to apply to the duration (between 0 and 1). // Default: 0.1
 *         },
 *         rate_limiter?: scalar|Param|null, // Rate limiter name to use when processing messages. // Resolved at compile time // Default: null
 *         priority?: int|Param, // Order in which "messenger:consume --all" consumes this transport, higher comes first. // Resolved at compile time // Default: 0
 *     }>,
 *     failure_transport?: scalar|Param|null, // Transport name to send failed messages to (after all retries have failed). // Resolved at compile time // Default: null
 *     stop_worker_on_signals?: Param|int|string|list<scalar|Param|null>,
 *     reject_redelivered_messages?: bool|Param, // Whether redeliveries should be rejected and retried through a new message instead of being handled directly. This mostly makes sense for AMQP, which redelivers messages that were neither acknowledged nor rejected. Disabling it avoids losing a message when the retry or the failure transport is unreachable, at the risk of a redelivery loop that blocks the queue. // Resolved at compile time // Default: true
 *     deduplication?: array{
 *         lock_factory?: scalar|Param|null, // The service ID of the lock factory used to deduplicate messages, "lock.factory" when not set. // Resolved at compile time // Default: null
 *     },
 *     identity_stamps?: bool|Param, // Adds a message id and a causation id to dispatched messages, and a correlation id at the start of each flow. // Resolved at compile time // Default: false
 *     default_bus?: scalar|Param|null, // Resolved at compile time // Default: null
 *     buses?: array<string, array{ // Default: {"messenger.bus.default":{"default_middleware":{"enabled":true,"allow_no_handlers":false,"allow_no_senders":true},"middleware":[],"messages":[],"unwrap_exceptions":false}}
 *         default_middleware?: Param|bool|string|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: true
 *             allow_no_handlers?: bool|Param, // Default: false
 *             allow_no_senders?: bool|Param, // Default: true
 *         },
 *         middleware?: Param|string|list<Param|string|array{ // Default: []
 *             id?: scalar|Param|null, // Resolved at compile time
 *             arguments?: list<mixed>,
 *         }>,
 *         messages?: Param|string|list<scalar|Param|null>,
 *         unwrap_exceptions?: bool|Param, // Whether the application gets the exception of the failing handler instead of a HandlerFailedException when it dispatches a message. // Resolved at compile time // Default: false
 *     }>,
 * }
 * @psalm-type WorkflowConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     workflows?: array<string, array{ // Default: []
 *         audit_trail?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *         },
 *         type?: "workflow"|"state_machine"|Param, // Resolved at compile time // Default: "state_machine"
 *         marking_store?: array{
 *             type?: "method"|Param, // Resolved at compile time
 *             property?: scalar|Param|null,
 *             service?: scalar|Param|null, // Resolved at compile time
 *         },
 *         supports?: Param|string|list<scalar|Param|null>,
 *         definition_validators?: list<scalar|Param|null>,
 *         support_strategy?: scalar|Param|null, // Resolved at compile time
 *         initial_marking?: \BackedEnum|Param|string|list<scalar|Param|null>,
 *         events_to_dispatch?: null|list<string|Param>,
 *         places?: Param|string|list<Param|string|array{ // Default: []
 *             name?: scalar|Param|null, // Resolved at compile time
 *             metadata?: array<string, mixed>,
 *         }>,
 *         transitions?: list<array{ // Default: []
 *             name?: string|Param, // Resolved at compile time
 *             guard?: string|Param, // An expression to block the transition. // Resolved at compile time
 *             from?: \BackedEnum|Param|string|list<Param|string|array{ // Default: []
 *                 place?: string|Param,
 *                 weight?: int|Param, // Default: 1
 *             }>,
 *             to?: \BackedEnum|Param|string|list<Param|string|array{ // Default: []
 *                 place?: string|Param,
 *                 weight?: int|Param, // Default: 1
 *             }>,
 *             weight?: int|Param, // Default: 1
 *             metadata?: array<string, mixed>,
 *         }>,
 *         metadata?: array<string, mixed>,
 *     }>,
 * }
 * @psalm-type HtmlSanitizerConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     sanitizers?: array<string, array{ // Default: []
 *         default_action?: "drop"|"block"|"allow"|Param, // Defines how the sanitizer must behave by default. // Resolved at compile time
 *         allow_safe_elements?: bool|Param, // Allows "safe" elements and attributes. // Resolved at compile time // Default: false
 *         allow_static_elements?: bool|Param, // Allows all static elements and attributes from the W3C Sanitizer API standard. // Resolved at compile time // Default: false
 *         allow_elements?: array<string, mixed>,
 *         block_elements?: Param|string|list<string|Param>,
 *         drop_elements?: Param|string|list<string|Param>,
 *         allow_attributes?: array<string, mixed>,
 *         drop_attributes?: array<string, mixed>,
 *         force_attributes?: array<string, array<string, string|Param>>,
 *         force_https_urls?: bool|Param, // Transforms URLs using the HTTP scheme to use the HTTPS scheme instead. // Default: false
 *         allowed_link_schemes?: Param|string|list<string|Param>,
 *         allowed_link_hosts?: Param|null|string|list<string|Param>,
 *         allow_relative_links?: bool|Param, // Allows relative URLs to be used in links href attributes. // Default: false
 *         allowed_media_schemes?: Param|string|list<string|Param>,
 *         allowed_media_hosts?: Param|null|string|list<string|Param>,
 *         allow_relative_medias?: bool|Param, // Allows relative URLs to be used in media source attributes (img, audio, video, ...). // Default: false
 *         with_attribute_sanitizers?: Param|string|list<string|Param>,
 *         without_attribute_sanitizers?: Param|string|list<string|Param>,
 *         max_input_length?: int|Param, // The maximum length allowed for the sanitized input. // Resolved at compile time // Default: 0
 *     }>,
 * }
 * @psalm-type TypeInfoConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     aliases?: array<string, scalar|Param|null>,
 * }
 * @psalm-type PropertyAccessConfig = bool|array{ // Property access configuration
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     magic_call?: bool|Param, // Resolved at compile time // Default: false
 *     magic_get?: bool|Param, // Resolved at compile time // Default: true
 *     magic_set?: bool|Param, // Resolved at compile time // Default: true
 *     throw_exception_on_invalid_index?: bool|Param, // Resolved at compile time // Default: false
 *     throw_exception_on_invalid_property_path?: bool|Param, // Resolved at compile time // Default: true
 *     wildcard_reads?: bool|Param, // Enables reading every element of a collection through a "[*]" wildcard. // Default: false
 * }
 * @psalm-type PropertyInfoConfig = bool|array{ // Property info configuration
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     with_constructor_extractor?: bool|Param, // Registers the constructor extractor. // Resolved at compile time // Default: true
 * }
 * @psalm-type UidConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     default_uuid_version?: 7|6|4|1|Param, // Default: 7
 *     name_based_uuid_version?: 5|3|Param, // Default: 5
 *     name_based_uuid_namespace?: scalar|Param|null,
 *     time_based_uuid_version?: 7|6|1|Param, // Default: 7
 *     time_based_uuid_node?: scalar|Param|null,
 *     uuid47_secret?: scalar|Param|null, // A high-entropy secret used by the "uuid47_transformer" service. Defaults to the "kernel.secret" parameter; the service is not registered when neither is defined. // Default: null
 * }
 * @psalm-type HttpClientConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     max_host_connections?: int|Param, // The maximum number of connections to a single host.
 *     recorder?: bool|array{ // Record HTTP exchanges into HAR files and replay them in tests (see RecorderHttpClient).
 *         enabled?: bool|Param|null, // Defaults to true when "framework.test" is enabled, to false otherwise. // Resolved at compile time // Default: null
 *         redactor?: scalar|Param|null, // Service id of a RedactorInterface; when set, "redact" and "redact_except" are ignored. // Resolved at compile time // Default: null
 *         redact?: list<scalar|Param|null>,
 *         redact_except?: list<scalar|Param|null>,
 *     },
 *     default_options?: array{
 *         vars?: array<string, mixed>,
 *         headers?: array<string, mixed>,
 *         max_redirects?: int|Param, // The maximum number of redirects to follow.
 *         http_version?: scalar|Param|null, // The default HTTP version, typically 1.1 or 2.0, leave to null for the best version.
 *         resolve?: array<string, scalar|Param|null>,
 *         proxy?: scalar|Param|null, // The URL of the proxy to pass requests through or null for automatic detection.
 *         no_proxy?: scalar|Param|null, // A comma separated list of hosts that do not require a proxy to be reached.
 *         timeout?: float|Param, // The idle timeout, defaults to the "default_socket_timeout" ini parameter.
 *         max_duration?: float|Param, // The maximum execution time for the request+response as a whole.
 *         max_connect_duration?: float|Param, // The maximum duration allowed for DNS + TCP + TLS connection; a value lower than or equal to 0 means unlimited.
 *         bindto?: scalar|Param|null, // A network interface name, IP address, a host name or a UNIX socket to bind to.
 *         verify_peer?: bool|Param, // Indicates if the peer should be verified in a TLS context.
 *         verify_host?: bool|Param, // Indicates if the host should exist as a certificate common name.
 *         cafile?: scalar|Param|null, // A certificate authority file.
 *         capath?: scalar|Param|null, // A directory that contains multiple certificate authority files.
 *         local_cert?: scalar|Param|null, // A PEM formatted certificate file.
 *         local_pk?: scalar|Param|null, // A private key file.
 *         passphrase?: scalar|Param|null, // The passphrase used to encrypt the "local_pk" file.
 *         ciphers?: scalar|Param|null, // A list of TLS ciphers separated by colons, commas or spaces (e.g. "RC3-SHA:TLS13-AES-128-GCM-SHA256"...).
 *         peer_fingerprint?: array{ // Associative array: hashing algorithm => hash(es).
 *             sha1?: mixed,
 *             pin-sha256?: mixed,
 *             md5?: mixed,
 *         },
 *         crypto_method?: scalar|Param|null, // The minimum version of TLS to accept; must be one of STREAM_CRYPTO_METHOD_TLSv*_CLIENT constants.
 *         extra?: array<string, mixed>,
 *         rate_limiter?: scalar|Param|null, // Rate limiter name to use for throttling requests. // Resolved at compile time // Default: null
 *         caching?: bool|array{ // Caching configuration.
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             cache_pool?: string|Param, // The taggable cache pool to use for storing the responses. // Resolved at compile time // Default: "cache.http_client"
 *             shared?: bool|Param, // Indicates whether the cache is shared (public) or private. // Default: true
 *             max_ttl?: int|Param, // The maximum TTL (in seconds) allowed for cached responses. // Default: 86400
 *         },
 *         retry_failed?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             base_uris?: Param|string|list<string|Param>,
 *             retry_strategy?: scalar|Param|null, // service id to override the retry strategy. // Resolved at compile time // Default: null
 *             http_codes?: Param|int|string|array<string, array{ // Default: []
 *                 code?: int|Param,
 *                 methods?: Param|string|list<string|Param>,
 *             }>,
 *             max_retries?: int|Param, // Default: 3
 *             delay?: int|Param, // Time in ms to delay (or the initial value when multiplier is used). // Default: 1000
 *             multiplier?: float|Param, // If greater than 1, delay will grow exponentially for each retry: delay * (multiple ^ retries). // Default: 2
 *             max_delay?: int|Param, // Max time in ms that a retry should ever be delayed (0 = infinite). // Default: 0
 *             jitter?: float|Param, // Randomness in percent (between 0 and 1) to apply to the delay. // Default: 0.1
 *         },
 *     },
 *     mock_response_factory?: scalar|Param|null, // `true` to always return empty 200 responses, or the id of the service to use to generate mock responses - which should be either an invokable or an iterable. // Resolved at compile time
 *     scoped_clients?: array<string, Param|string|array{ // Default: []
 *         scope?: scalar|Param|null, // The regular expression that the request URL must match before adding the other options. When none is provided, the base URI is used instead. The regular expression should end with a "/", for example "https://api\.github\.com/", so that it doesn't match other hosts.
 *         base_uri?: scalar|Param|null, // The URI to resolve relative URLs, following rules in RFC 3985, section 2.
 *         auth_basic?: scalar|Param|null, // An HTTP Basic authentication "username:password".
 *         auth_bearer?: scalar|Param|null, // A token enabling HTTP Bearer authorization.
 *         auth_ntlm?: scalar|Param|null, // A "username:password" pair to use Microsoft NTLM authentication (requires the cURL extension).
 *         query?: array<string, scalar|Param|null>,
 *         mock_response_factory?: scalar|Param|null, // `true` to always return empty 200 responses, `false` to disable mocking, or the id of the service to use to generate mock responses (invokable or iterable). // Resolved at compile time
 *         headers?: array<string, mixed>,
 *         max_redirects?: int|Param, // The maximum number of redirects to follow.
 *         http_version?: scalar|Param|null, // The default HTTP version, typically 1.1 or 2.0, leave to null for the best version.
 *         resolve?: array<string, scalar|Param|null>,
 *         proxy?: scalar|Param|null, // The URL of the proxy to pass requests through or null for automatic detection.
 *         no_proxy?: scalar|Param|null, // A comma separated list of hosts that do not require a proxy to be reached.
 *         timeout?: float|Param, // The idle timeout, defaults to the "default_socket_timeout" ini parameter.
 *         max_duration?: float|Param, // The maximum execution time for the request+response as a whole.
 *         max_connect_duration?: float|Param, // The maximum duration allowed for DNS + TCP + TLS connection; a value lower than or equal to 0 means unlimited.
 *         bindto?: scalar|Param|null, // A network interface name, IP address, a host name or a UNIX socket to bind to.
 *         verify_peer?: bool|Param, // Indicates if the peer should be verified in a TLS context.
 *         verify_host?: bool|Param, // Indicates if the host should exist as a certificate common name.
 *         cafile?: scalar|Param|null, // A certificate authority file.
 *         capath?: scalar|Param|null, // A directory that contains multiple certificate authority files.
 *         local_cert?: scalar|Param|null, // A PEM formatted certificate file.
 *         local_pk?: scalar|Param|null, // A private key file.
 *         passphrase?: scalar|Param|null, // The passphrase used to encrypt the "local_pk" file.
 *         ciphers?: scalar|Param|null, // A list of TLS ciphers separated by colons, commas or spaces (e.g. "RC3-SHA:TLS13-AES-128-GCM-SHA256"...).
 *         peer_fingerprint?: array{ // Associative array: hashing algorithm => hash(es).
 *             sha1?: mixed,
 *             pin-sha256?: mixed,
 *             md5?: mixed,
 *         },
 *         crypto_method?: scalar|Param|null, // The minimum version of TLS to accept; must be one of STREAM_CRYPTO_METHOD_TLSv*_CLIENT constants.
 *         extra?: array<string, mixed>,
 *         rate_limiter?: scalar|Param|null, // Rate limiter name to use for throttling requests. // Resolved at compile time // Default: null
 *         caching?: bool|array{ // Caching configuration.
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             cache_pool?: string|Param, // The taggable cache pool to use for storing the responses. // Resolved at compile time // Default: "cache.http_client"
 *             shared?: bool|Param, // Indicates whether the cache is shared (public) or private. // Default: true
 *             max_ttl?: int|Param, // The maximum TTL (in seconds) allowed for cached responses. // Default: 86400
 *         },
 *         retry_failed?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             base_uris?: Param|string|list<string|Param>,
 *             retry_strategy?: scalar|Param|null, // service id to override the retry strategy. // Resolved at compile time // Default: null
 *             http_codes?: Param|int|string|array<string, array{ // Default: []
 *                 code?: int|Param,
 *                 methods?: Param|string|list<string|Param>,
 *             }>,
 *             max_retries?: int|Param, // Default: 3
 *             delay?: int|Param, // Time in ms to delay (or the initial value when multiplier is used). // Default: 1000
 *             multiplier?: float|Param, // If greater than 1, delay will grow exponentially for each retry: delay * (multiple ^ retries). // Default: 2
 *             max_delay?: int|Param, // Max time in ms that a retry should ever be delayed (0 = infinite). // Default: 0
 *             jitter?: float|Param, // Randomness in percent (between 0 and 1) to apply to the delay. // Default: 0.1
 *         },
 *     }>,
 * }
 * @psalm-type MailerConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     message_bus?: scalar|Param|null, // The message bus to use. Defaults to the default bus if the Messenger component is installed. // Resolved at compile time // Default: null
 *     dsn?: scalar|Param|null, // Default: null
 *     transports?: array<string, Param|string|array{ // Default: []
 *         dsn?: scalar|Param|null,
 *         rate_limiter?: scalar|Param|null, // Rate limiter name used to limit the number of messages sent through this transport; when the limit is exceeded, sending fails with a RateLimitExceededException. // Resolved at compile time // Default: null
 *     }>,
 *     envelope?: array{ // Mailer Envelope configuration
 *         sender?: scalar|Param|null,
 *         recipients?: Param|string|list<scalar|Param|null>,
 *         allowed_recipients?: Param|string|list<scalar|Param|null>,
 *     },
 *     headers?: array<string, Param|string|array{ // Default: []
 *         value?: mixed,
 *     }>,
 *     tracking?: array{ // Default open/click tracking for every message that does not carry an explicit "X-Track" header; null keeps each provider's default. An "X-Track" entry in the "headers" option wins over this one.
 *         opens?: true|false|Param|null, // Default: null
 *         clicks?: true|false|Param|null, // Default: null
 *     },
 *     dkim_signer?: bool|array{ // DKIM signer configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         key?: scalar|Param|null, // Key content, or path to key (in PEM format with the `file://` prefix) // Default: ""
 *         domain?: scalar|Param|null, // Default: ""
 *         select?: scalar|Param|null, // Default: ""
 *         passphrase?: scalar|Param|null, // The private key passphrase // Default: ""
 *         options?: array<string, mixed>,
 *     },
 *     smime_signer?: bool|array{ // S/MIME signer configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         key?: scalar|Param|null, // Path to key (in PEM format) // Default: ""
 *         certificate?: scalar|Param|null, // Path to certificate (in PEM format without the `file://` prefix) // Default: ""
 *         passphrase?: scalar|Param|null, // The private key passphrase // Default: null
 *         extra_certificates?: scalar|Param|null, // Default: null
 *         sign_options?: int|Param, // Default: null
 *     },
 *     smime_encrypter?: bool|array{ // S/MIME encrypter configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         repository?: scalar|Param|null, // S/MIME certificate repository service. This service shall implement the `Symfony\Component\Mailer\EventListener\SmimeCertificateRepositoryInterface`. // Resolved at compile time // Default: ""
 *         certificates?: array<string, scalar|Param|null>,
 *         on_missing_certificate?: "send_unencrypted"|"fail"|"encrypt"|"skip"|Param, // Default behavior when a recipient has no S/MIME certificate: "send_unencrypted" (send the message unencrypted, deprecated since 8.2), "fail" (throw an exception), "encrypt" (encrypt for the recipients that have a certificate, the others receive an unreadable message), "skip" (encrypt for the recipients that have a certificate and drop the others from the envelope; note that "mailer.envelope.recipients" is applied afterwards and overrides that list). Can be overridden per message by setting the "X-SMime-Encrypt" header to one of these values. // Default: "send_unencrypted"
 *         encrypt_for_sender?: bool|Param, // Also encrypt for the sender, when a certificate is available for its address, so that the sender can read the messages it sent. // Default: false
 *         cipher?: int|Param, // A set of algorithms used to encrypt the message // Default: null
 *     },
 *     pgp_signer?: bool|array{ // PGP/MIME signer configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         secret_key?: scalar|Param|null, // Path to the secret key (ASCII armored format without the `file://` prefix) // Default: ""
 *         public_key?: scalar|Param|null, // Path to the public key (ASCII armored format without the `file://` prefix) // Default: null
 *         passphrase?: scalar|Param|null, // The secret key passphrase // Default: null
 *         binary?: scalar|Param|null, // Path to the GnuPG binary // Default: "gpg"
 *         digest_algorithm?: "SHA224"|"SHA256"|"SHA384"|"SHA512"|Param, // The digest algorithm used to sign the message // Default: "SHA512"
 *     },
 *     pgp_encrypter?: bool|array{ // PGP/MIME encrypter configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         repository?: scalar|Param|null, // Service or class implementing `Symfony\Component\Mailer\EventListener\PgpPublicKeyRepositoryInterface` to provide recipient PGP public keys. // Resolved at compile time // Default: ""
 *         keys?: array<string, scalar|Param|null>,
 *         binary?: scalar|Param|null, // Path to the GnuPG binary // Default: "gpg"
 *         cipher_algorithm?: "AES"|"AES192"|"AES256"|"TWOFISH"|"CAMELLIA128"|"CAMELLIA192"|"CAMELLIA256"|Param, // The cipher algorithm used to encrypt the message // Default: "AES256"
 *         timeout?: float|Param, // Timeout in seconds for the GPG process (null for no timeout) // Default: 60.0
 *         hide_recipients?: bool|Param, // Hide every recipient's key ID in the encrypted message (gpg --hidden-recipient-file). Recipients listed in the Bcc header are always hidden regardless of this option; set it to true to also hide To and Cc recipients. // Default: false
 *         on_missing_key?: "fail"|"encrypt"|"skip"|Param, // Default behavior when a recipient has no PGP public key: "fail" (throw an exception), "encrypt" (encrypt for the recipients that have a key, the others receive an unreadable message), "skip" (encrypt for the recipients that have a key and drop the others from the envelope; note that "mailer.envelope.recipients" is applied afterwards and overrides that list). The message is never sent unencrypted. Can be overridden per message by setting the "X-Pgp-Encrypt" header to one of these values. // Default: "fail"
 *         encrypt_for_sender?: bool|Param, // Also encrypt for the sender, when a public key is available for its address, so that the sender can read the messages it sent. // Default: false
 *     },
 * }
 * @psalm-type FrameworkConfig = array{
 *     secret?: scalar|Param|null, // A secret that must not change. The options that sign data default to it and take a list of secrets to rotate theirs.
 *     http_method_override?: bool|Param, // Set true to enable support for the '_method' request parameter to determine the intended HTTP method on POST requests. // Resolved at compile time // Default: false
 *     allowed_http_method_override?: null|list<string|Param>,
 *     trust_x_sendfile_type_header?: scalar|Param|null, // Set true to enable support for xsendfile in binary file responses. // Default: "%env(bool:default::SYMFONY_TRUST_X_SENDFILE_TYPE_HEADER)%"
 *     ide?: scalar|Param|null, // Deprecated: Setting the "framework.ide.ide" configuration option is deprecated, use the "SYMFONY_IDE" env var instead. // Default: null
 *     test?: bool|Param, // Resolved at compile time
 *     default_locale?: scalar|Param|null, // Default: "en"
 *     set_locale_from_accept_language?: bool|Param, // Whether to use the Accept-Language HTTP header to set the Request locale (only when the "_locale" request attribute is not passed). // Default: false
 *     set_content_language_from_locale?: bool|Param, // Whether to set the Content-Language HTTP header on the Response using the Request locale. // Default: false
 *     enabled_locales?: list<scalar|Param|null>,
 *     trusted_hosts?: Param|string|list<scalar|Param|null>,
 *     trusted_proxies?: mixed, // Default: ["%env(default::SYMFONY_TRUSTED_PROXIES)%"]
 *     trusted_headers?: Param|string|list<scalar|Param|null>,
 *     error_controller?: scalar|Param|null, // Default: "error_controller"
 *     handle_all_throwables?: bool|Param, // HttpKernel will handle all kinds of \Throwable. // Default: true
 *     csrf_protection?: bool|array{
 *         enabled?: scalar|Param|null, // Resolved at compile time // Default: null
 *         stateless_token_ids?: list<scalar|Param|null>,
 *         check_header?: scalar|Param|null, // Whether to check the CSRF token in a header in addition to a cookie when using stateless protection. // Default: false
 *         cookie_name?: scalar|Param|null, // The name of the cookie to use when using stateless protection. // Default: "csrf-token"
 *     },
 *     form?: bool|array{ // Form configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         csrf_protection?: bool|array{
 *             enabled?: scalar|Param|null, // Resolved at compile time // Default: null
 *             token_id?: scalar|Param|null, // Default: null
 *             field_name?: scalar|Param|null, // Default: "_token"
 *             field_attr?: array<string, scalar|Param|null>,
 *         },
 *     },
 *     http_cache?: bool|array{ // HTTP cache configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         debug?: bool|Param, // Default: "%kernel.debug%"
 *         trace_level?: "none"|"short"|"full"|Param,
 *         trace_header?: scalar|Param|null,
 *         cache_status?: scalar|Param|null, // Enables the RFC 9211 "Cache-Status" response header and names this cache in it, e.g. "Symfony". No header is added when null.
 *         default_ttl?: int|Param,
 *         private_headers?: list<scalar|Param|null>,
 *         skip_response_headers?: list<scalar|Param|null>,
 *         allow_reload?: bool|Param,
 *         allow_revalidate?: bool|Param,
 *         stale_while_revalidate?: int|Param,
 *         stale_if_error?: int|Param,
 *         terminate_on_cache_hit?: bool|Param, // Deprecated: Setting the "framework.http_cache.terminate_on_cache_hit.terminate_on_cache_hit" configuration option is deprecated. It will be removed in version 9.0.
 *     },
 *     esi?: bool|array{ // ESI configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     ssi?: bool|array{ // SSI configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     fragments?: bool|array{ // Fragments configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         hinclude_default_template?: scalar|Param|null, // Deprecated: Setting the "framework.fragments.hinclude_default_template.hinclude_default_template" configuration option is deprecated. It will be removed in version 9.0. // Default: null
 *         path?: scalar|Param|null, // Default: "/_fragment"
 *     },
 *     uri_signer?: array{ // URI signer configuration
 *         secret?: Param|string|list<scalar|Param|null>,
 *         expiration?: int|Param, // Default expiration of signed URIs, in seconds. // Default: null
 *     },
 *     profiler?: bool|array{ // Profiler configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         collect?: bool|Param, // Default: true
 *         collect_parameter?: scalar|Param|null, // The name of the parameter to use to enable or disable collection on a per request basis. // Default: null
 *         only_exceptions?: bool|Param, // Default: false
 *         only_main_requests?: bool|Param, // Default: false
 *         excluded_paths?: Param|string|list<scalar|Param|null>,
 *         excluded_http_codes?: Param|int|string|list<Param|string|list<scalar|Param|null>>,
 *         dsn?: scalar|Param|null, // Resolved at compile time // Default: "file:%kernel.cache_dir%/profiler"
 *         collect_serializer_data?: true|Param, // Deprecated: Setting the "framework.profiler.collect_serializer_data.collect_serializer_data" configuration option is deprecated. It will be removed in version 9.0. // Default: true
 *     },
 *     workflows?: WorkflowConfig,
 *     router?: RouterConfig,
 *     assets?: AssetConfig,
 *     asset_mapper?: mixed,
 *     translator?: TranslationConfig,
 *     validation?: ValidationConfig,
 *     serializer?: SerializerConfig,
 *     property_access?: PropertyAccessConfig,
 *     type_info?: TypeInfoConfig,
 *     property_info?: PropertyInfoConfig,
 *     cache?: CacheConfig,
 *     web_link?: mixed,
 *     lock?: LockConfig,
 *     semaphore?: mixed,
 *     messenger?: MessengerConfig,
 *     scheduler?: mixed,
 *     http_client?: HttpClientConfig,
 *     mailer?: MailerConfig,
 *     notifier?: mixed,
 *     rate_limiter?: mixed,
 *     uid?: UidConfig,
 *     html_sanitizer?: HtmlSanitizerConfig,
 *     webhook?: mixed,
 *     remote_event?: mixed,
 *     json_streamer?: mixed,
 *     session?: bool|array{ // Session configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         storage_factory_id?: scalar|Param|null, // Defaults to "session.storage.factory.mock_file" when "framework.test" is true, to "session.storage.factory.native" otherwise. // Resolved at compile time // Default: null
 *         handler_id?: scalar|Param|null, // Defaults to using the native session handler, or to the native *file* session handler if "save_path" is not null.
 *         name?: scalar|Param|null,
 *         cookie_lifetime?: scalar|Param|null,
 *         cookie_path?: scalar|Param|null,
 *         cookie_domain?: scalar|Param|null,
 *         cookie_secure?: true|false|"auto"|Param, // Resolved at compile time // Default: "auto"
 *         cookie_httponly?: bool|Param, // Default: true
 *         cookie_samesite?: null|"lax"|"strict"|"none"|Param, // Default: "lax"
 *         use_cookies?: bool|Param,
 *         gc_divisor?: scalar|Param|null,
 *         gc_probability?: scalar|Param|null,
 *         gc_maxlifetime?: scalar|Param|null,
 *         save_path?: scalar|Param|null, // Defaults to "%kernel.share_dir%/sessions" if the "handler_id" option is not null.
 *         metadata_update_threshold?: int|Param, // Seconds to wait between 2 session metadata updates. // Default: 0
 *         isolate_attributes?: bool|Param, // Whether to deep-clone the values read from and passed to session attributes, so that only values passed to set() are saved. // Default: false
 *     },
 *     request?: bool|array{ // Request configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         formats?: array<string, Param|string|list<scalar|Param|null>>,
 *         serializer?: scalar|Param|null, // Service id of the serializer that maps request payloads and query strings to controller arguments with #[MapRequestPayload] and #[MapQueryString], e.g. "serializer.api" for the named serializer "api". // Resolved at compile time // Default: null
 *     },
 *     response?: array{ // Response configuration
 *         serializer?: scalar|Param|null, // Service id of the serializer that serializes the values returned by controllers with #[Serialize], e.g. "serializer.api" for the named serializer "api". // Resolved at compile time // Default: null
 *     },
 *     php_errors?: array{ // PHP errors handling configuration
 *         log?: mixed, // Use the application logger instead of the PHP logger for logging PHP errors. // Resolved at compile time // Default: true
 *         throw?: bool|Param|null, // Throw PHP errors as \ErrorException instances. Enabled by default when debug is enabled. // Resolved at compile time // Default: null
 *     },
 *     exceptions?: array<string, array{ // Default: []
 *         log_level?: scalar|Param|null, // The level of log message. Null to let Symfony decide. // Default: null
 *         status_code?: scalar|Param|null, // The status code of the response. Null or 0 to let Symfony decide. // Default: null
 *         log_channel?: scalar|Param|null, // The channel of log message. Null to let Symfony decide. // Resolved at compile time // Default: null
 *     }>,
 *     disallow_search_engine_index?: bool|Param|null, // Enabled by default when debug is enabled. // Resolved at compile time // Default: null
 *     secrets?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *         vault_directory?: scalar|Param|null, // Default: "%kernel.project_dir%/config/secrets/%kernel.runtime_environment%"
 *         local_dotenv_file?: scalar|Param|null, // Resolved at compile time // Default: "%kernel.project_dir%/.env.%kernel.environment%.local"
 *         decryption_env_var?: scalar|Param|null, // Resolved at compile time // Default: "base64:default::SYMFONY_DECRYPTION_SECRET"
 *     },
 * }
 * @psalm-type TwigConfig = array{
 *     form_themes?: list<scalar|Param|null>,
 *     globals?: array<string, array{ // Default: []
 *         id?: scalar|Param|null, // Resolved at compile time
 *         type?: scalar|Param|null, // Resolved at compile time
 *         value?: mixed,
 *         ...<string, mixed>
 *     }>,
 *     autoescape_service?: scalar|Param|null, // Resolved at compile time // Default: null
 *     autoescape_service_method?: scalar|Param|null, // Default: null
 *     cache?: scalar|Param|null, // Resolved at compile time // Default: true
 *     charset?: scalar|Param|null, // Default: "%kernel.charset%"
 *     debug?: bool|Param, // Resolved at compile time // Default: "%kernel.debug%"
 *     strict_variables?: bool|Param, // Default: "%kernel.debug%"
 *     auto_reload?: scalar|Param|null, // Resolved at compile time
 *     optimizations?: int|Param,
 *     default_path?: scalar|Param|null, // The default path used to load templates. // Resolved at compile time // Default: "%kernel.project_dir%/templates"
 *     file_name_pattern?: Param|string|list<scalar|Param|null>,
 *     paths?: array<string, mixed>,
 *     date?: array{ // The default format options used by the date filter.
 *         format?: scalar|Param|null, // Default: "F j, Y H:i"
 *         interval_format?: scalar|Param|null, // Default: "%d days"
 *         timezone?: scalar|Param|null, // The timezone used when formatting dates, when set to null, the timezone returned by date_default_timezone_get() is used. // Default: null
 *     },
 *     number_format?: array{ // The default format options for the number_format filter.
 *         decimals?: int|Param, // Default: 0
 *         decimal_point?: scalar|Param|null, // Default: "."
 *         thousands_separator?: scalar|Param|null, // Default: ","
 *     },
 *     mailer?: array{
 *         html_to_text_converter?: scalar|Param|null, // A service implementing the "Symfony\Component\Mime\HtmlToTextConverter\HtmlToTextConverterInterface". // Resolved at compile time // Default: null
 *     },
 * }
 * @psalm-type MonologConfig = array{
 *     use_microseconds?: scalar|Param|null, // Default: true
 *     timezone?: string|Param, // The timezone used for the timestamp of every log record (e.g. "UTC" or "Europe/Paris"). Defaults to the PHP default timezone. // Default: null
 *     channels?: list<scalar|Param|null>,
 *     handlers?: array<string, array{ // Default: []
 *         type?: scalar|Param|null,
 *         id?: scalar|Param|null,
 *         enabled?: bool|Param, // Default: true
 *         priority?: scalar|Param|null, // Default: 0
 *         level?: scalar|Param|null, // Default: "DEBUG"
 *         bubble?: bool|Param, // Default: true
 *         interactive_only?: bool|Param, // Default: false
 *         app_name?: scalar|Param|null, // Default: null
 *         include_stacktraces?: bool|Param, // Default: false
 *         base_path?: scalar|Param|null, // Default: null
 *         process_psr_3_messages?: array{
 *             enabled?: bool|Param|null, // Default: null
 *             date_format?: scalar|Param|null,
 *             remove_used_context_fields?: bool|Param,
 *             ...<string, mixed>
 *         },
 *         path?: scalar|Param|null, // Default: "%kernel.logs_dir%/%kernel.environment%.log"
 *         file_permission?: scalar|Param|null, // Default: null
 *         use_locking?: bool|Param, // Default: false
 *         filename_format?: scalar|Param|null, // Default: "{filename}-{date}"
 *         date_format?: scalar|Param|null, // Default: "Y-m-d"
 *         ident?: scalar|Param|null, // Default: "php"
 *         logopts?: scalar|Param|null, // Default: 1
 *         facility?: scalar|Param|null, // Default: "user"
 *         max_files?: scalar|Param|null, // Default: 0
 *         action_level?: scalar|Param|null, // Default: "WARNING"
 *         activation_strategy?: scalar|Param|null, // Default: null
 *         stop_buffering?: bool|Param, // Default: true
 *         passthru_level?: scalar|Param|null, // Default: null
 *         excluded_http_codes?: list<array{ // Default: []
 *             code?: scalar|Param|null,
 *             urls?: list<scalar|Param|null>,
 *         }>,
 *         accepted_levels?: list<scalar|Param|null>,
 *         min_level?: scalar|Param|null, // Default: "DEBUG"
 *         max_level?: scalar|Param|null, // Default: "EMERGENCY"
 *         buffer_size?: scalar|Param|null, // Default: 0
 *         flush_on_overflow?: bool|Param, // Default: false
 *         handler?: scalar|Param|null,
 *         url?: scalar|Param|null,
 *         exchange?: scalar|Param|null,
 *         exchange_name?: scalar|Param|null, // Default: "log"
 *         channel?: scalar|Param|null, // Default: null
 *         bot_name?: scalar|Param|null, // Default: "Monolog"
 *         use_attachment?: scalar|Param|null, // Default: true
 *         use_short_attachment?: scalar|Param|null, // Default: false
 *         include_extra?: scalar|Param|null, // Default: false
 *         icon_emoji?: scalar|Param|null, // Default: null
 *         webhook_url?: scalar|Param|null,
 *         exclude_fields?: list<scalar|Param|null>,
 *         token?: scalar|Param|null,
 *         region?: scalar|Param|null,
 *         source?: scalar|Param|null,
 *         use_ssl?: bool|Param, // Default: true
 *         user?: mixed,
 *         title?: scalar|Param|null, // Default: null
 *         host?: scalar|Param|null, // Default: null
 *         port?: scalar|Param|null, // Default: 514
 *         rfc?: scalar|Param|null, // Default: 1
 *         config?: list<scalar|Param|null>,
 *         members?: list<scalar|Param|null>,
 *         connection_string?: scalar|Param|null,
 *         timeout?: scalar|Param|null,
 *         time?: scalar|Param|null, // Default: 60
 *         deduplication_level?: scalar|Param|null, // Default: 400
 *         store?: scalar|Param|null, // Default: null
 *         connection_timeout?: scalar|Param|null,
 *         persistent?: bool|Param,
 *         message_type?: scalar|Param|null, // Default: 0
 *         expand_newlines?: bool|Param, // Default: false
 *         parse_mode?: scalar|Param|null, // Default: null
 *         disable_webpage_preview?: bool|Param|null, // Default: null
 *         disable_notification?: bool|Param|null, // Default: null
 *         split_long_messages?: bool|Param, // Default: false
 *         delay_between_messages?: bool|Param, // Default: false
 *         topic?: int|Param, // Default: null
 *         factor?: int|Param, // Default: 1
 *         tags?: Param|string|list<scalar|Param|null>,
 *         console_formatter_options?: mixed, // Default: []
 *         formatter?: scalar|Param|null,
 *         nested?: bool|Param, // Default: false
 *         publisher?: Param|string|array{
 *             id?: scalar|Param|null,
 *             hostname?: scalar|Param|null,
 *             port?: scalar|Param|null, // Default: 12201
 *             chunk_size?: scalar|Param|null, // Default: 1420
 *             encoder?: "json"|"compressed_json"|Param,
 *         },
 *         mongodb?: Param|string|array{
 *             id?: scalar|Param|null, // ID of a MongoDB\Client service
 *             uri?: scalar|Param|null,
 *             username?: scalar|Param|null,
 *             password?: scalar|Param|null,
 *             database?: scalar|Param|null, // Default: "monolog"
 *             collection?: scalar|Param|null, // Default: "logs"
 *         },
 *         elasticsearch?: Param|string|array{
 *             id?: scalar|Param|null,
 *             hosts?: list<scalar|Param|null>,
 *             host?: scalar|Param|null,
 *             port?: scalar|Param|null, // Default: 9200
 *             transport?: scalar|Param|null, // Default: "Http"
 *             user?: scalar|Param|null, // Default: null
 *             password?: scalar|Param|null, // Default: null
 *         },
 *         index?: scalar|Param|null, // Default: "monolog"
 *         document_type?: scalar|Param|null, // Default: "logs"
 *         ignore_error?: scalar|Param|null, // Default: false
 *         redis?: Param|string|array{
 *             id?: scalar|Param|null,
 *             host?: scalar|Param|null,
 *             password?: scalar|Param|null, // Default: null
 *             port?: scalar|Param|null, // Default: 6379
 *             database?: scalar|Param|null, // Default: 0
 *             key_name?: scalar|Param|null, // Default: "monolog_redis"
 *         },
 *         predis?: Param|string|array{ // Deprecated: The "predis" option is deprecated and ignored, use the "redis" option to configure the Predis client.
 *             id?: scalar|Param|null,
 *             host?: scalar|Param|null,
 *         },
 *         from_email?: scalar|Param|null,
 *         to_email?: Param|string|list<scalar|Param|null>,
 *         subject?: scalar|Param|null,
 *         content_type?: scalar|Param|null, // Default: null
 *         headers?: list<scalar|Param|null>,
 *         parameters?: list<scalar|Param|null>,
 *         mailer?: scalar|Param|null, // Default: null
 *         email_prototype?: Param|string|array{
 *             id?: scalar|Param|null,
 *             method?: scalar|Param|null, // Default: null
 *         },
 *         verbosity_levels?: array{
 *             VERBOSITY_QUIET?: scalar|Param|null, // Default: "ERROR"
 *             VERBOSITY_NORMAL?: scalar|Param|null, // Default: "WARNING"
 *             VERBOSITY_VERBOSE?: scalar|Param|null, // Default: "NOTICE"
 *             VERBOSITY_VERY_VERBOSE?: scalar|Param|null, // Default: "INFO"
 *             VERBOSITY_DEBUG?: scalar|Param|null, // Default: "DEBUG"
 *         },
 *         channels?: Param|string|array{
 *             type?: scalar|Param|null,
 *             elements?: list<scalar|Param|null>,
 *             ...<string, mixed>
 *         },
 *     }>,
 * }
 * @psalm-type SuluCoreConfig = array{
 *     webspace?: array{
 *         config_dir?: scalar|Param|null, // Default: "%kernel.project_dir%/config/webspaces"
 *     },
 *     fields_defaults?: array{
 *         translations?: array{
 *             id?: scalar|Param|null, // Default: "public.id"
 *             title?: scalar|Param|null, // Default: "public.title"
 *             name?: scalar|Param|null, // Default: "public.name"
 *             created?: scalar|Param|null, // Default: "public.created"
 *             changed?: scalar|Param|null, // Default: "public.changed"
 *         },
 *         widths?: array{
 *             id?: scalar|Param|null, // Default: "50px"
 *         },
 *     },
 *     cache_dir?: scalar|Param|null, // Default: "%kernel.cache_dir%/sulu"
 *     cache?: array{
 *         memoize?: array{
 *             default_lifetime?: scalar|Param|null, // Default: 1
 *         },
 *     },
 *     locales?: array<string, scalar|Param|null>,
 *     translations?: list<scalar|Param|null>,
 *     fallback_locale?: scalar|Param|null, // Default: "en"
 * }
 * @psalm-type DoctrineConfig = array{
 *     dbal?: array{
 *         default_connection?: scalar|Param|null,
 *         types?: array<string, Param|string|array{ // Default: []
 *             class?: scalar|Param|null,
 *         }>,
 *         driver_schemes?: array<string, scalar|Param|null>,
 *         connections?: array<string, array{ // Default: []
 *             url?: scalar|Param|null, // A URL with connection information; any parameter value parsed from this string will override explicitly set parameters
 *             dbname?: scalar|Param|null,
 *             host?: scalar|Param|null, // Defaults to "localhost" at runtime.
 *             port?: scalar|Param|null, // Defaults to null at runtime.
 *             user?: scalar|Param|null, // Defaults to "root" at runtime.
 *             password?: scalar|Param|null, // Defaults to null at runtime.
 *             dbname_suffix?: scalar|Param|null, // Adds the given suffix to the configured database name, this option has no effects for the SQLite platform
 *             application_name?: scalar|Param|null,
 *             charset?: scalar|Param|null,
 *             path?: scalar|Param|null,
 *             memory?: bool|Param,
 *             unix_socket?: scalar|Param|null, // The unix socket to use for MySQL
 *             persistent?: bool|Param, // True to use as persistent connection for the ibm_db2 driver
 *             protocol?: scalar|Param|null, // The protocol to use for the ibm_db2 driver (default to TCPIP if omitted)
 *             service?: bool|Param, // True to use SERVICE_NAME as connection parameter instead of SID for Oracle
 *             servicename?: scalar|Param|null, // Overrules dbname parameter if given and used as SERVICE_NAME or SID connection parameter for Oracle depending on the service parameter.
 *             sessionMode?: scalar|Param|null, // The session mode to use for the oci8 driver
 *             server?: scalar|Param|null, // The name of a running database server to connect to for SQL Anywhere.
 *             default_dbname?: scalar|Param|null, // Override the default database (postgres) to connect to for PostgreSQL connection.
 *             sslmode?: scalar|Param|null, // Determines whether or with what priority a SSL TCP/IP connection will be negotiated with the server for PostgreSQL.
 *             sslrootcert?: scalar|Param|null, // The name of a file containing SSL certificate authority (CA) certificate(s). If the file exists, the server's certificate will be verified to be signed by one of these authorities.
 *             sslcert?: scalar|Param|null, // The path to the SSL client certificate file for PostgreSQL.
 *             sslkey?: scalar|Param|null, // The path to the SSL client key file for PostgreSQL.
 *             sslcrl?: scalar|Param|null, // The file name of the SSL certificate revocation list for PostgreSQL.
 *             pooled?: bool|Param, // True to use a pooled server with the oci8/pdo_oracle driver
 *             MultipleActiveResultSets?: bool|Param, // Configuring MultipleActiveResultSets for the pdo_sqlsrv driver
 *             instancename?: scalar|Param|null, // Optional parameter, complete whether to add the INSTANCE_NAME parameter in the connection. It is generally used to connect to an Oracle RAC server to select the name of a particular instance.
 *             connectstring?: scalar|Param|null, // Complete Easy Connect connection descriptor, see https://docs.oracle.com/database/121/NETAG/naming.htm.When using this option, you will still need to provide the user and password parameters, but the other parameters will no longer be used. Note that when using this parameter, the getHost and getPort methods from Doctrine\DBAL\Connection will no longer function as expected.
 *             driver?: scalar|Param|null, // Default: "pdo_mysql"
 *             auto_commit?: bool|Param,
 *             schema_filter?: scalar|Param|null,
 *             logging?: bool|Param, // Default: true
 *             profiling?: bool|Param, // Default: true
 *             profiling_collect_backtrace?: bool|Param, // Enables collecting backtraces when profiling is enabled // Default: false
 *             profiling_collect_schema_errors?: bool|Param, // Enables collecting schema errors when profiling is enabled // Default: true
 *             server_version?: scalar|Param|null,
 *             idle_connection_ttl?: int|Param, // Default: 600
 *             driver_class?: scalar|Param|null,
 *             wrapper_class?: scalar|Param|null,
 *             keep_replica?: bool|Param,
 *             options?: array<string, mixed>,
 *             mapping_types?: array<string, scalar|Param|null>,
 *             default_table_options?: array<string, scalar|Param|null>,
 *             schema_manager_factory?: scalar|Param|null, // Default: "doctrine.dbal.default_schema_manager_factory"
 *             result_cache?: scalar|Param|null,
 *             replicas?: array<string, array{ // Default: []
 *                 url?: scalar|Param|null, // A URL with connection information; any parameter value parsed from this string will override explicitly set parameters
 *                 dbname?: scalar|Param|null,
 *                 host?: scalar|Param|null, // Defaults to "localhost" at runtime.
 *                 port?: scalar|Param|null, // Defaults to null at runtime.
 *                 user?: scalar|Param|null, // Defaults to "root" at runtime.
 *                 password?: scalar|Param|null, // Defaults to null at runtime.
 *                 dbname_suffix?: scalar|Param|null, // Adds the given suffix to the configured database name, this option has no effects for the SQLite platform
 *                 application_name?: scalar|Param|null,
 *                 charset?: scalar|Param|null,
 *                 path?: scalar|Param|null,
 *                 memory?: bool|Param,
 *                 unix_socket?: scalar|Param|null, // The unix socket to use for MySQL
 *                 persistent?: bool|Param, // True to use as persistent connection for the ibm_db2 driver
 *                 protocol?: scalar|Param|null, // The protocol to use for the ibm_db2 driver (default to TCPIP if omitted)
 *                 service?: bool|Param, // True to use SERVICE_NAME as connection parameter instead of SID for Oracle
 *                 servicename?: scalar|Param|null, // Overrules dbname parameter if given and used as SERVICE_NAME or SID connection parameter for Oracle depending on the service parameter.
 *                 sessionMode?: scalar|Param|null, // The session mode to use for the oci8 driver
 *                 server?: scalar|Param|null, // The name of a running database server to connect to for SQL Anywhere.
 *                 default_dbname?: scalar|Param|null, // Override the default database (postgres) to connect to for PostgreSQL connection.
 *                 sslmode?: scalar|Param|null, // Determines whether or with what priority a SSL TCP/IP connection will be negotiated with the server for PostgreSQL.
 *                 sslrootcert?: scalar|Param|null, // The name of a file containing SSL certificate authority (CA) certificate(s). If the file exists, the server's certificate will be verified to be signed by one of these authorities.
 *                 sslcert?: scalar|Param|null, // The path to the SSL client certificate file for PostgreSQL.
 *                 sslkey?: scalar|Param|null, // The path to the SSL client key file for PostgreSQL.
 *                 sslcrl?: scalar|Param|null, // The file name of the SSL certificate revocation list for PostgreSQL.
 *                 pooled?: bool|Param, // True to use a pooled server with the oci8/pdo_oracle driver
 *                 MultipleActiveResultSets?: bool|Param, // Configuring MultipleActiveResultSets for the pdo_sqlsrv driver
 *                 instancename?: scalar|Param|null, // Optional parameter, complete whether to add the INSTANCE_NAME parameter in the connection. It is generally used to connect to an Oracle RAC server to select the name of a particular instance.
 *                 connectstring?: scalar|Param|null, // Complete Easy Connect connection descriptor, see https://docs.oracle.com/database/121/NETAG/naming.htm.When using this option, you will still need to provide the user and password parameters, but the other parameters will no longer be used. Note that when using this parameter, the getHost and getPort methods from Doctrine\DBAL\Connection will no longer function as expected.
 *                 ...<string, mixed>
 *             }>,
 *             ...<string, mixed>
 *         }>,
 *     }|array{
 *         default_connection?: scalar|Param|null,
 *         types?: array<string, Param|string|array{ // Default: []
 *             class?: scalar|Param|null,
 *         }>,
 *         driver_schemes?: array<string, scalar|Param|null>,
 *         url?: scalar|Param|null, // A URL with connection information; any parameter value parsed from this string will override explicitly set parameters
 *         dbname?: scalar|Param|null,
 *         host?: scalar|Param|null, // Defaults to "localhost" at runtime.
 *         port?: scalar|Param|null, // Defaults to null at runtime.
 *         user?: scalar|Param|null, // Defaults to "root" at runtime.
 *         password?: scalar|Param|null, // Defaults to null at runtime.
 *         dbname_suffix?: scalar|Param|null, // Adds the given suffix to the configured database name, this option has no effects for the SQLite platform
 *         application_name?: scalar|Param|null,
 *         charset?: scalar|Param|null,
 *         path?: scalar|Param|null,
 *         memory?: bool|Param,
 *         unix_socket?: scalar|Param|null, // The unix socket to use for MySQL
 *         persistent?: bool|Param, // True to use as persistent connection for the ibm_db2 driver
 *         protocol?: scalar|Param|null, // The protocol to use for the ibm_db2 driver (default to TCPIP if omitted)
 *         service?: bool|Param, // True to use SERVICE_NAME as connection parameter instead of SID for Oracle
 *         servicename?: scalar|Param|null, // Overrules dbname parameter if given and used as SERVICE_NAME or SID connection parameter for Oracle depending on the service parameter.
 *         sessionMode?: scalar|Param|null, // The session mode to use for the oci8 driver
 *         server?: scalar|Param|null, // The name of a running database server to connect to for SQL Anywhere.
 *         default_dbname?: scalar|Param|null, // Override the default database (postgres) to connect to for PostgreSQL connection.
 *         sslmode?: scalar|Param|null, // Determines whether or with what priority a SSL TCP/IP connection will be negotiated with the server for PostgreSQL.
 *         sslrootcert?: scalar|Param|null, // The name of a file containing SSL certificate authority (CA) certificate(s). If the file exists, the server's certificate will be verified to be signed by one of these authorities.
 *         sslcert?: scalar|Param|null, // The path to the SSL client certificate file for PostgreSQL.
 *         sslkey?: scalar|Param|null, // The path to the SSL client key file for PostgreSQL.
 *         sslcrl?: scalar|Param|null, // The file name of the SSL certificate revocation list for PostgreSQL.
 *         pooled?: bool|Param, // True to use a pooled server with the oci8/pdo_oracle driver
 *         MultipleActiveResultSets?: bool|Param, // Configuring MultipleActiveResultSets for the pdo_sqlsrv driver
 *         instancename?: scalar|Param|null, // Optional parameter, complete whether to add the INSTANCE_NAME parameter in the connection. It is generally used to connect to an Oracle RAC server to select the name of a particular instance.
 *         connectstring?: scalar|Param|null, // Complete Easy Connect connection descriptor, see https://docs.oracle.com/database/121/NETAG/naming.htm.When using this option, you will still need to provide the user and password parameters, but the other parameters will no longer be used. Note that when using this parameter, the getHost and getPort methods from Doctrine\DBAL\Connection will no longer function as expected.
 *         driver?: scalar|Param|null, // Default: "pdo_mysql"
 *         auto_commit?: bool|Param,
 *         schema_filter?: scalar|Param|null,
 *         logging?: bool|Param, // Default: true
 *         profiling?: bool|Param, // Default: true
 *         profiling_collect_backtrace?: bool|Param, // Enables collecting backtraces when profiling is enabled // Default: false
 *         profiling_collect_schema_errors?: bool|Param, // Enables collecting schema errors when profiling is enabled // Default: true
 *         server_version?: scalar|Param|null,
 *         idle_connection_ttl?: int|Param, // Default: 600
 *         driver_class?: scalar|Param|null,
 *         wrapper_class?: scalar|Param|null,
 *         keep_replica?: bool|Param,
 *         options?: array<string, mixed>,
 *         mapping_types?: array<string, scalar|Param|null>,
 *         default_table_options?: array<string, scalar|Param|null>,
 *         schema_manager_factory?: scalar|Param|null, // Default: "doctrine.dbal.default_schema_manager_factory"
 *         result_cache?: scalar|Param|null,
 *         replicas?: array<string, array{ // Default: []
 *             url?: scalar|Param|null, // A URL with connection information; any parameter value parsed from this string will override explicitly set parameters
 *             dbname?: scalar|Param|null,
 *             host?: scalar|Param|null, // Defaults to "localhost" at runtime.
 *             port?: scalar|Param|null, // Defaults to null at runtime.
 *             user?: scalar|Param|null, // Defaults to "root" at runtime.
 *             password?: scalar|Param|null, // Defaults to null at runtime.
 *             dbname_suffix?: scalar|Param|null, // Adds the given suffix to the configured database name, this option has no effects for the SQLite platform
 *             application_name?: scalar|Param|null,
 *             charset?: scalar|Param|null,
 *             path?: scalar|Param|null,
 *             memory?: bool|Param,
 *             unix_socket?: scalar|Param|null, // The unix socket to use for MySQL
 *             persistent?: bool|Param, // True to use as persistent connection for the ibm_db2 driver
 *             protocol?: scalar|Param|null, // The protocol to use for the ibm_db2 driver (default to TCPIP if omitted)
 *             service?: bool|Param, // True to use SERVICE_NAME as connection parameter instead of SID for Oracle
 *             servicename?: scalar|Param|null, // Overrules dbname parameter if given and used as SERVICE_NAME or SID connection parameter for Oracle depending on the service parameter.
 *             sessionMode?: scalar|Param|null, // The session mode to use for the oci8 driver
 *             server?: scalar|Param|null, // The name of a running database server to connect to for SQL Anywhere.
 *             default_dbname?: scalar|Param|null, // Override the default database (postgres) to connect to for PostgreSQL connection.
 *             sslmode?: scalar|Param|null, // Determines whether or with what priority a SSL TCP/IP connection will be negotiated with the server for PostgreSQL.
 *             sslrootcert?: scalar|Param|null, // The name of a file containing SSL certificate authority (CA) certificate(s). If the file exists, the server's certificate will be verified to be signed by one of these authorities.
 *             sslcert?: scalar|Param|null, // The path to the SSL client certificate file for PostgreSQL.
 *             sslkey?: scalar|Param|null, // The path to the SSL client key file for PostgreSQL.
 *             sslcrl?: scalar|Param|null, // The file name of the SSL certificate revocation list for PostgreSQL.
 *             pooled?: bool|Param, // True to use a pooled server with the oci8/pdo_oracle driver
 *             MultipleActiveResultSets?: bool|Param, // Configuring MultipleActiveResultSets for the pdo_sqlsrv driver
 *             instancename?: scalar|Param|null, // Optional parameter, complete whether to add the INSTANCE_NAME parameter in the connection. It is generally used to connect to an Oracle RAC server to select the name of a particular instance.
 *             connectstring?: scalar|Param|null, // Complete Easy Connect connection descriptor, see https://docs.oracle.com/database/121/NETAG/naming.htm.When using this option, you will still need to provide the user and password parameters, but the other parameters will no longer be used. Note that when using this parameter, the getHost and getPort methods from Doctrine\DBAL\Connection will no longer function as expected.
 *             ...<string, mixed>
 *         }>,
 *     },
 *     orm?: array{
 *         default_entity_manager?: scalar|Param|null,
 *         enable_native_lazy_objects?: bool|Param, // Deprecated: The "enable_native_lazy_objects" option is deprecated and will be removed in DoctrineBundle 4.0, as native lazy objects are now always enabled. // Default: true
 *         controller_resolver?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: true
 *             auto_mapping?: bool|Param, // Deprecated: The "doctrine.orm.controller_resolver.auto_mapping.auto_mapping" option is deprecated and will be removed in DoctrineBundle 4.0, as it only accepts `false` since 3.0. // Set to true to enable using route placeholders as lookup criteria when the primary key doesn't match the argument name // Default: false
 *             evict_cache?: bool|Param, // Set to true to fetch the entity from the database instead of using the cache, if any // Default: false
 *         },
 *         entity_managers?: array<string, array{ // Default: []
 *             query_cache_driver?: Param|string|array{
 *                 type?: scalar|Param|null, // Default: null
 *                 id?: scalar|Param|null,
 *                 pool?: scalar|Param|null,
 *             },
 *             metadata_cache_driver?: Param|string|array{
 *                 type?: scalar|Param|null, // Default: null
 *                 id?: scalar|Param|null,
 *                 pool?: scalar|Param|null,
 *             },
 *             result_cache_driver?: Param|string|array{
 *                 type?: scalar|Param|null, // Default: null
 *                 id?: scalar|Param|null,
 *                 pool?: scalar|Param|null,
 *             },
 *             entity_listeners?: array{
 *                 entities?: array<string, array{ // Default: []
 *                     listeners?: array<string, array{ // Default: []
 *                         events?: list<array{ // Default: []
 *                             type?: scalar|Param|null,
 *                             method?: scalar|Param|null, // Default: null
 *                         }>,
 *                     }>,
 *                 }>,
 *                 ...<string, mixed>
 *             },
 *             connection?: scalar|Param|null,
 *             class_metadata_factory_name?: scalar|Param|null, // Default: "Doctrine\\ORM\\Mapping\\ClassMetadataFactory"
 *             default_repository_class?: scalar|Param|null, // Default: "Doctrine\\ORM\\EntityRepository"
 *             auto_mapping?: scalar|Param|null, // Default: false
 *             auto_discover_entities?: bool|Param|null, // Registers all entity classes discovered by the container scan, removing the need for explicit "mappings". When not set, enabled if neither "mappings" nor "auto_mapping" is configured and Symfony 8.2 and doctrine/orm 3.6 are available. // Default: null
 *             naming_strategy?: scalar|Param|null, // Default: "doctrine.orm.naming_strategy.default"
 *             quote_strategy?: scalar|Param|null, // Default: "doctrine.orm.quote_strategy.default"
 *             typed_field_mapper?: scalar|Param|null, // Default: "doctrine.orm.typed_field_mapper.default"
 *             entity_listener_resolver?: scalar|Param|null, // Default: null
 *             fetch_mode_subselect_batch_size?: scalar|Param|null,
 *             use_schema_editor_api?: bool|Param|null, // Set to "true" or "false" to explicitly opt in or out of the schema editor API for schema generation. Requires doctrine/dbal 4.5 or higher and doctrine/orm 3.8 or higher. // Default: null
 *             repository_factory?: scalar|Param|null, // Default: "doctrine.orm.container_repository_factory"
 *             schema_ignore_classes?: list<scalar|Param|null>,
 *             validate_xml_mapping?: bool|Param, // Set to "true" to opt-in to the new mapping driver mode that was added in Doctrine ORM 2.14 and will be mandatory in ORM 3.0. See https://github.com/doctrine/orm/pull/6728. // Default: false
 *             second_level_cache?: array{
 *                 region_cache_driver?: Param|string|array{
 *                     type?: scalar|Param|null, // Default: null
 *                     id?: scalar|Param|null,
 *                     pool?: scalar|Param|null,
 *                 },
 *                 region_lock_lifetime?: scalar|Param|null, // Default: 60
 *                 log_enabled?: bool|Param, // Default: true
 *                 region_lifetime?: scalar|Param|null, // Default: 3600
 *                 enabled?: bool|Param, // Default: true
 *                 factory?: scalar|Param|null,
 *                 regions?: array<string, array{ // Default: []
 *                     cache_driver?: Param|string|array{
 *                         type?: scalar|Param|null, // Default: null
 *                         id?: scalar|Param|null,
 *                         pool?: scalar|Param|null,
 *                     },
 *                     lock_path?: scalar|Param|null, // Default: "%kernel.cache_dir%/doctrine/orm/slc/filelock"
 *                     lock_lifetime?: scalar|Param|null, // Default: 60
 *                     type?: scalar|Param|null, // Default: "default"
 *                     lifetime?: scalar|Param|null, // Default: null
 *                     service?: scalar|Param|null,
 *                     name?: scalar|Param|null,
 *                 }>,
 *                 loggers?: array<string, array{ // Default: []
 *                     name?: scalar|Param|null,
 *                     service?: scalar|Param|null,
 *                 }>,
 *             },
 *             hydrators?: array<string, scalar|Param|null>,
 *             mappings?: array<string, Param|bool|string|array{ // Default: []
 *                 mapping?: scalar|Param|null, // Default: true
 *                 type?: scalar|Param|null,
 *                 dir?: scalar|Param|null,
 *                 alias?: scalar|Param|null, // Deprecated: The "doctrine.orm.entity_managers..mappings..alias.alias" option is deprecated and will be removed in DoctrineBundle 4.0, as Doctrine ORM no longer supports entity namespace aliases.
 *                 prefix?: scalar|Param|null,
 *                 is_bundle?: bool|Param,
 *             }>,
 *             dql?: array{
 *                 string_functions?: array<string, scalar|Param|null>,
 *                 numeric_functions?: array<string, scalar|Param|null>,
 *                 datetime_functions?: array<string, scalar|Param|null>,
 *             },
 *             filters?: array<string, Param|string|array{ // Default: []
 *                 class?: scalar|Param|null,
 *                 enabled?: bool|Param, // Default: false
 *                 parameters?: array<string, mixed>,
 *                 ...<string, mixed>
 *             }>,
 *             identity_generation_preferences?: array<string, scalar|Param|null>,
 *         }>,
 *         resolve_target_entities?: array<string, scalar|Param|null>,
 *     }|array{
 *         default_entity_manager?: scalar|Param|null,
 *         enable_native_lazy_objects?: bool|Param, // Deprecated: The "enable_native_lazy_objects" option is deprecated and will be removed in DoctrineBundle 4.0, as native lazy objects are now always enabled. // Default: true
 *         controller_resolver?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: true
 *             auto_mapping?: bool|Param, // Deprecated: The "doctrine.orm.controller_resolver.auto_mapping.auto_mapping" option is deprecated and will be removed in DoctrineBundle 4.0, as it only accepts `false` since 3.0. // Set to true to enable using route placeholders as lookup criteria when the primary key doesn't match the argument name // Default: false
 *             evict_cache?: bool|Param, // Set to true to fetch the entity from the database instead of using the cache, if any // Default: false
 *         },
 *         resolve_target_entities?: array<string, scalar|Param|null>,
 *         query_cache_driver?: Param|string|array{
 *             type?: scalar|Param|null, // Default: null
 *             id?: scalar|Param|null,
 *             pool?: scalar|Param|null,
 *         },
 *         metadata_cache_driver?: Param|string|array{
 *             type?: scalar|Param|null, // Default: null
 *             id?: scalar|Param|null,
 *             pool?: scalar|Param|null,
 *         },
 *         result_cache_driver?: Param|string|array{
 *             type?: scalar|Param|null, // Default: null
 *             id?: scalar|Param|null,
 *             pool?: scalar|Param|null,
 *         },
 *         entity_listeners?: array{
 *             entities?: array<string, array{ // Default: []
 *                 listeners?: array<string, array{ // Default: []
 *                     events?: list<array{ // Default: []
 *                         type?: scalar|Param|null,
 *                         method?: scalar|Param|null, // Default: null
 *                     }>,
 *                 }>,
 *             }>,
 *             ...<string, mixed>
 *         },
 *         connection?: scalar|Param|null,
 *         class_metadata_factory_name?: scalar|Param|null, // Default: "Doctrine\\ORM\\Mapping\\ClassMetadataFactory"
 *         default_repository_class?: scalar|Param|null, // Default: "Doctrine\\ORM\\EntityRepository"
 *         auto_mapping?: scalar|Param|null, // Default: false
 *         auto_discover_entities?: bool|Param|null, // Registers all entity classes discovered by the container scan, removing the need for explicit "mappings". When not set, enabled if neither "mappings" nor "auto_mapping" is configured and Symfony 8.2 and doctrine/orm 3.6 are available. // Default: null
 *         naming_strategy?: scalar|Param|null, // Default: "doctrine.orm.naming_strategy.default"
 *         quote_strategy?: scalar|Param|null, // Default: "doctrine.orm.quote_strategy.default"
 *         typed_field_mapper?: scalar|Param|null, // Default: "doctrine.orm.typed_field_mapper.default"
 *         entity_listener_resolver?: scalar|Param|null, // Default: null
 *         fetch_mode_subselect_batch_size?: scalar|Param|null,
 *         use_schema_editor_api?: bool|Param|null, // Set to "true" or "false" to explicitly opt in or out of the schema editor API for schema generation. Requires doctrine/dbal 4.5 or higher and doctrine/orm 3.8 or higher. // Default: null
 *         repository_factory?: scalar|Param|null, // Default: "doctrine.orm.container_repository_factory"
 *         schema_ignore_classes?: list<scalar|Param|null>,
 *         validate_xml_mapping?: bool|Param, // Set to "true" to opt-in to the new mapping driver mode that was added in Doctrine ORM 2.14 and will be mandatory in ORM 3.0. See https://github.com/doctrine/orm/pull/6728. // Default: false
 *         second_level_cache?: array{
 *             region_cache_driver?: Param|string|array{
 *                 type?: scalar|Param|null, // Default: null
 *                 id?: scalar|Param|null,
 *                 pool?: scalar|Param|null,
 *             },
 *             region_lock_lifetime?: scalar|Param|null, // Default: 60
 *             log_enabled?: bool|Param, // Default: true
 *             region_lifetime?: scalar|Param|null, // Default: 3600
 *             enabled?: bool|Param, // Default: true
 *             factory?: scalar|Param|null,
 *             regions?: array<string, array{ // Default: []
 *                 cache_driver?: Param|string|array{
 *                     type?: scalar|Param|null, // Default: null
 *                     id?: scalar|Param|null,
 *                     pool?: scalar|Param|null,
 *                 },
 *                 lock_path?: scalar|Param|null, // Default: "%kernel.cache_dir%/doctrine/orm/slc/filelock"
 *                 lock_lifetime?: scalar|Param|null, // Default: 60
 *                 type?: scalar|Param|null, // Default: "default"
 *                 lifetime?: scalar|Param|null, // Default: null
 *                 service?: scalar|Param|null,
 *                 name?: scalar|Param|null,
 *             }>,
 *             loggers?: array<string, array{ // Default: []
 *                 name?: scalar|Param|null,
 *                 service?: scalar|Param|null,
 *             }>,
 *         },
 *         hydrators?: array<string, scalar|Param|null>,
 *         mappings?: array<string, Param|bool|string|array{ // Default: []
 *             mapping?: scalar|Param|null, // Default: true
 *             type?: scalar|Param|null,
 *             dir?: scalar|Param|null,
 *             alias?: scalar|Param|null, // Deprecated: The "doctrine.orm.entity_managers..mappings..alias.alias" option is deprecated and will be removed in DoctrineBundle 4.0, as Doctrine ORM no longer supports entity namespace aliases.
 *             prefix?: scalar|Param|null,
 *             is_bundle?: bool|Param,
 *         }>,
 *         dql?: array{
 *             string_functions?: array<string, scalar|Param|null>,
 *             numeric_functions?: array<string, scalar|Param|null>,
 *             datetime_functions?: array<string, scalar|Param|null>,
 *         },
 *         filters?: array<string, Param|string|array{ // Default: []
 *             class?: scalar|Param|null,
 *             enabled?: bool|Param, // Default: false
 *             parameters?: array<string, mixed>,
 *             ...<string, mixed>
 *         }>,
 *         identity_generation_preferences?: array<string, scalar|Param|null>,
 *     },
 * }
 * @psalm-type FosRestConfig = array{
 *     disable_csrf_role?: scalar|Param|null, // Default: null
 *     unauthorized_challenge?: scalar|Param|null, // Default: null
 *     param_fetcher_listener?: Param|bool|string|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         force?: bool|Param, // Default: false
 *         service?: scalar|Param|null, // Default: null
 *     },
 *     cache_dir?: scalar|Param|null, // Default: "%kernel.cache_dir%/fos_rest"
 *     allowed_methods_listener?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         service?: scalar|Param|null, // Default: null
 *     },
 *     routing_loader?: bool|Param, // Default: false
 *     body_converter?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         validate?: scalar|Param|null, // Default: false
 *         validation_errors_argument?: scalar|Param|null, // Default: "validationErrors"
 *     },
 *     service?: array{
 *         serializer?: scalar|Param|null, // Default: null
 *         view_handler?: scalar|Param|null, // Default: "fos_rest.view_handler.default"
 *         validator?: scalar|Param|null, // Default: "validator"
 *     },
 *     serializer?: array{
 *         version?: scalar|Param|null, // Default: null
 *         groups?: list<scalar|Param|null>,
 *         serialize_null?: bool|Param, // Default: false
 *     },
 *     zone?: list<array{ // Default: []
 *         path?: scalar|Param|null, // use the urldecoded format // Default: null
 *         host?: scalar|Param|null, // Default: null
 *         methods?: Param|string|list<scalar|Param|null>,
 *         ips?: Param|string|list<scalar|Param|null>,
 *     }>,
 *     view?: array{
 *         mime_types?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             service?: scalar|Param|null, // Default: null
 *             formats?: array<string, Param|string|list<scalar|Param|null>>,
 *         },
 *         formats?: array<string, bool|Param>,
 *         view_response_listener?: Param|bool|string|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             force?: bool|Param, // Default: false
 *             service?: scalar|Param|null, // Default: null
 *         },
 *         failed_validation?: scalar|Param|null, // Default: 400
 *         empty_content?: scalar|Param|null, // Default: 204
 *         serialize_null?: bool|Param, // Default: false
 *         jsonp_handler?: array{
 *             callback_param?: scalar|Param|null, // Default: "callback"
 *             mime_type?: scalar|Param|null, // Default: "application/javascript+jsonp"
 *         },
 *     },
 *     exception?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         map_exception_codes?: bool|Param, // Enables an event listener that maps exception codes to response status codes based on the map configured with the "fos_rest.exception.codes" option. // Default: false
 *         exception_listener?: bool|Param, // Default: false
 *         serialize_exceptions?: bool|Param, // Default: false
 *         flatten_exception_format?: "legacy"|"rfc7807"|Param, // Default: "legacy"
 *         serializer_error_renderer?: bool|Param, // Default: false
 *         codes?: array<string, int|Param>,
 *         messages?: array<string, bool|Param>,
 *         debug?: bool|Param, // Default: true
 *     },
 *     body_listener?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         service?: scalar|Param|null, // Default: null
 *         default_format?: scalar|Param|null, // Default: null
 *         throw_exception_on_unsupported_content_type?: bool|Param, // Default: false
 *         decoders?: array<string, scalar|Param|null>,
 *         array_normalizer?: Param|string|array{
 *             service?: scalar|Param|null, // Default: null
 *             forms?: bool|Param, // Default: false
 *         },
 *     },
 *     format_listener?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         service?: scalar|Param|null, // Default: null
 *         rules?: list<array{ // Default: []
 *             path?: scalar|Param|null, // URL path info // Default: null
 *             host?: scalar|Param|null, // URL host name // Default: null
 *             methods?: mixed, // Method for URL // Default: null
 *             attributes?: array<string, mixed>,
 *             stop?: bool|Param, // Default: false
 *             prefer_extension?: bool|Param, // Default: true
 *             fallback_format?: scalar|Param|null, // Default: "html"
 *             priorities?: Param|string|list<scalar|Param|null>,
 *         }>,
 *         ...<string, mixed>
 *     },
 *     versioning?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         default_version?: scalar|Param|null, // Default: null
 *         resolvers?: array{
 *             query?: bool|array{
 *                 enabled?: bool|Param, // Resolved at compile time // Default: true
 *                 parameter_name?: scalar|Param|null, // Default: "version"
 *             },
 *             custom_header?: bool|array{
 *                 enabled?: bool|Param, // Resolved at compile time // Default: true
 *                 header_name?: scalar|Param|null, // Default: "X-Accept-Version"
 *             },
 *             media_type?: bool|array{
 *                 enabled?: bool|Param, // Resolved at compile time // Default: true
 *                 regex?: scalar|Param|null, // Default: "/(v|version)=(?P<version>[0-9\\.]+)/"
 *             },
 *         },
 *         guessing_order?: list<scalar|Param|null>,
 *     },
 * }
 * @psalm-type JmsSerializerConfig = array{
 *     twig_enabled?: scalar|Param|null, // Default: "default"
 *     profiler?: scalar|Param|null, // Default: true
 *     enum_support?: scalar|Param|null, // Default: false
 *     default_value_property_reader_support?: scalar|Param|null, // Default: false
 *     handlers?: array{
 *         datetime?: array{
 *             default_format?: scalar|Param|null, // Default: "Y-m-d\\TH:i:sP"
 *             default_deserialization_formats?: list<scalar|Param|null>,
 *             default_timezone?: scalar|Param|null, // Default: "Europe/Vienna"
 *             cdata?: scalar|Param|null, // Default: true
 *         },
 *         array_collection?: array{
 *             initialize_excluded?: bool|Param, // Default: false
 *         },
 *         symfony_uid?: array{
 *             default_format?: scalar|Param|null, // Default: "canonical"
 *             cdata?: scalar|Param|null, // Default: true
 *         },
 *     },
 *     subscribers?: array{
 *         doctrine_proxy?: array{
 *             initialize_excluded?: bool|Param, // Default: false
 *             initialize_virtual_types?: bool|Param, // Default: false
 *         },
 *     },
 *     object_constructors?: array{
 *         doctrine?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: true
 *             fallback_strategy?: "null"|"exception"|"fallback"|Param, // Default: "null"
 *         },
 *     },
 *     property_naming?: Param|string|array{
 *         id?: scalar|Param|null,
 *         separator?: scalar|Param|null, // Default: "_"
 *         lower_case?: bool|Param, // Default: true
 *     },
 *     expression_evaluator?: Param|string|array{
 *         id?: scalar|Param|null, // Default: "jms_serializer.expression_evaluator"
 *     },
 *     metadata?: array{
 *         warmup?: array{
 *             paths?: array{
 *                 included?: list<scalar|Param|null>,
 *                 excluded?: list<scalar|Param|null>,
 *             },
 *         },
 *         cache?: scalar|Param|null, // Default: "file"
 *         debug?: bool|Param, // Default: true
 *         file_cache?: array{
 *             dir?: scalar|Param|null, // Default: null
 *         },
 *         include_interfaces?: bool|Param, // Default: false
 *         auto_detection?: bool|Param, // Default: true
 *         infer_types_from_doc_block?: bool|Param, // Default: false
 *         infer_types_from_doctrine_metadata?: bool|Param, // Infers type information from Doctrine metadata if no explicit type has been defined for a property. // Default: true
 *         directories?: array<string, array{ // Default: []
 *             path?: scalar|Param|null,
 *             namespace_prefix?: scalar|Param|null, // Default: ""
 *         }>,
 *     },
 *     visitors?: array{
 *         json_serialization?: array{
 *             depth?: scalar|Param|null,
 *             options?: scalar|Param|null, // Default: 1024
 *         },
 *         json_deserialization?: array{
 *             options?: scalar|Param|null, // Default: 0
 *             strict?: bool|Param, // Default: false
 *         },
 *         xml_serialization?: array{
 *             version?: scalar|Param|null,
 *             encoding?: scalar|Param|null,
 *             format_output?: bool|Param, // Default: false
 *             default_root_name?: scalar|Param|null,
 *             default_root_ns?: scalar|Param|null, // Default: ""
 *         },
 *         xml_deserialization?: array{
 *             doctype_whitelist?: list<scalar|Param|null>,
 *             external_entities?: bool|Param, // Default: false
 *             options?: scalar|Param|null, // Default: 0
 *         },
 *     },
 *     default_context?: array{
 *         serialization?: Param|string|array{
 *             id?: scalar|Param|null,
 *             serialize_null?: scalar|Param|null, // Flag if null values should be serialized
 *             enable_max_depth_checks?: scalar|Param|null, // Flag to enable the max-depth exclusion strategy
 *             attributes?: array<string, scalar|Param|null>,
 *             groups?: list<scalar|Param|null>,
 *             version?: scalar|Param|null, // Application version to use in exclusion strategies
 *         },
 *         deserialization?: Param|string|array{
 *             id?: scalar|Param|null,
 *             serialize_null?: scalar|Param|null, // Flag if null values should be serialized
 *             enable_max_depth_checks?: scalar|Param|null, // Flag to enable the max-depth exclusion strategy
 *             attributes?: array<string, scalar|Param|null>,
 *             groups?: list<scalar|Param|null>,
 *             version?: scalar|Param|null, // Application version to use in exclusion strategies
 *         },
 *     },
 *     instances?: array<string, array{ // Default: []
 *         inherit?: bool|Param, // Default: false
 *         enum_support?: scalar|Param|null, // Default: false
 *         default_value_property_reader_support?: scalar|Param|null, // Default: false
 *         handlers?: array{
 *             datetime?: array{
 *                 default_format?: scalar|Param|null, // Default: "Y-m-d\\TH:i:sP"
 *                 default_deserialization_formats?: list<scalar|Param|null>,
 *                 default_timezone?: scalar|Param|null, // Default: "Europe/Vienna"
 *                 cdata?: scalar|Param|null, // Default: true
 *             },
 *             array_collection?: array{
 *                 initialize_excluded?: bool|Param, // Default: false
 *             },
 *             symfony_uid?: array{
 *                 default_format?: scalar|Param|null, // Default: "canonical"
 *                 cdata?: scalar|Param|null, // Default: true
 *             },
 *         },
 *         subscribers?: array{
 *             doctrine_proxy?: array{
 *                 initialize_excluded?: bool|Param, // Default: false
 *                 initialize_virtual_types?: bool|Param, // Default: false
 *             },
 *         },
 *         object_constructors?: array{
 *             doctrine?: bool|array{
 *                 enabled?: bool|Param, // Resolved at compile time // Default: true
 *                 fallback_strategy?: "null"|"exception"|"fallback"|Param, // Default: "null"
 *             },
 *         },
 *         property_naming?: Param|string|array{
 *             id?: scalar|Param|null,
 *             separator?: scalar|Param|null, // Default: "_"
 *             lower_case?: bool|Param, // Default: true
 *         },
 *         expression_evaluator?: Param|string|array{
 *             id?: scalar|Param|null, // Default: "jms_serializer.expression_evaluator"
 *         },
 *         metadata?: array{
 *             warmup?: array{
 *                 paths?: array{
 *                     included?: list<scalar|Param|null>,
 *                     excluded?: list<scalar|Param|null>,
 *                 },
 *             },
 *             cache?: scalar|Param|null, // Default: "file"
 *             debug?: bool|Param, // Default: true
 *             file_cache?: array{
 *                 dir?: scalar|Param|null, // Default: null
 *             },
 *             include_interfaces?: bool|Param, // Default: false
 *             auto_detection?: bool|Param, // Default: true
 *             infer_types_from_doc_block?: bool|Param, // Default: false
 *             infer_types_from_doctrine_metadata?: bool|Param, // Infers type information from Doctrine metadata if no explicit type has been defined for a property. // Default: true
 *             directories?: array<string, array{ // Default: []
 *                 path?: scalar|Param|null,
 *                 namespace_prefix?: scalar|Param|null, // Default: ""
 *             }>,
 *         },
 *         visitors?: array{
 *             json_serialization?: array{
 *                 depth?: scalar|Param|null,
 *                 options?: scalar|Param|null, // Default: 1024
 *             },
 *             json_deserialization?: array{
 *                 options?: scalar|Param|null, // Default: 0
 *                 strict?: bool|Param, // Default: false
 *             },
 *             xml_serialization?: array{
 *                 version?: scalar|Param|null,
 *                 encoding?: scalar|Param|null,
 *                 format_output?: bool|Param, // Default: false
 *                 default_root_name?: scalar|Param|null,
 *                 default_root_ns?: scalar|Param|null, // Default: ""
 *             },
 *             xml_deserialization?: array{
 *                 doctype_whitelist?: list<scalar|Param|null>,
 *                 external_entities?: bool|Param, // Default: false
 *                 options?: scalar|Param|null, // Default: 0
 *             },
 *         },
 *         default_context?: array{
 *             serialization?: Param|string|array{
 *                 id?: scalar|Param|null,
 *                 serialize_null?: scalar|Param|null, // Flag if null values should be serialized
 *                 enable_max_depth_checks?: scalar|Param|null, // Flag to enable the max-depth exclusion strategy
 *                 attributes?: array<string, scalar|Param|null>,
 *                 groups?: list<scalar|Param|null>,
 *                 version?: scalar|Param|null, // Application version to use in exclusion strategies
 *             },
 *             deserialization?: Param|string|array{
 *                 id?: scalar|Param|null,
 *                 serialize_null?: scalar|Param|null, // Flag if null values should be serialized
 *                 enable_max_depth_checks?: scalar|Param|null, // Flag to enable the max-depth exclusion strategy
 *                 attributes?: array<string, scalar|Param|null>,
 *                 groups?: list<scalar|Param|null>,
 *                 version?: scalar|Param|null, // Application version to use in exclusion strategies
 *             },
 *         },
 *     }>,
 * }
 * @psalm-type FosHttpCacheConfig = array{
 *     generate_url_type?: "auto"|1|0|3|2|Param, // Set what URLs to generate on CacheManager::invalidate/refresh and InvalidationListener. Auto tries to guess the right mode based on your proxy client.
 *     cacheable?: array{
 *         response?: array{
 *             additional_status?: list<scalar|Param|null>,
 *             expression?: scalar|Param|null, // Expression to decide whether response is cacheable. Replaces the default status codes. // Default: null
 *         },
 *     },
 *     cache_control?: array{
 *         defaults?: array{
 *             overwrite?: bool|Param, // Whether to overwrite existing cache headers // Default: false
 *         },
 *         ttl_header?: scalar|Param|null, // Specify the header name to use with the cache_control.reverse_proxy_ttl setting // Default: "X-Reverse-Proxy-TTL"
 *         rules?: list<array{ // Default: []
 *             match?: array{
 *                 path?: scalar|Param|null, // Request path. // Default: null
 *                 query_string?: scalar|Param|null, // Request query string. // Default: null
 *                 host?: scalar|Param|null, // Request host name. // Default: null
 *                 methods?: Param|string|array<string, scalar|Param|null>,
 *                 ips?: Param|string|array<string, scalar|Param|null>,
 *                 attributes?: array<string, scalar|Param|null>,
 *                 additional_response_status?: list<scalar|Param|null>,
 *                 match_response?: scalar|Param|null, // Expression to decide whether response should be matched. Replaces cacheable configuration. // Default: null
 *                 expression_language?: scalar|Param|null, // Service name of a custom ExpressionLanguage to use.
 *             },
 *             headers?: array{
 *                 overwrite?: "default"|true|false|Param, // Whether to overwrite cache headers for this rule, defaults to the cache_control.defaults.overwrite setting // Default: "default"
 *                 cache_control?: array{ // Add the specified cache control directives.
 *                     max_age?: scalar|Param|null,
 *                     s_maxage?: scalar|Param|null,
 *                     private?: bool|Param,
 *                     public?: bool|Param,
 *                     must_revalidate?: bool|Param,
 *                     proxy_revalidate?: bool|Param,
 *                     no_transform?: bool|Param,
 *                     no_cache?: bool|Param,
 *                     no_store?: bool|Param,
 *                     stale_if_error?: scalar|Param|null,
 *                     stale_while_revalidate?: scalar|Param|null,
 *                 },
 *                 etag?: "weak"|"strong"|false|Param, // Set a simple ETag which is just the md5 hash of the response body. You can specify which type of ETag you want by passing "strong" or "weak". // Default: false
 *                 last_modified?: scalar|Param|null, // Set a default last modified timestamp if none is set yet. Value must be parseable by DateTime
 *                 reverse_proxy_ttl?: scalar|Param|null, // Specify a custom time to live in seconds for your caching proxy. This value is sent in the custom header configured in cache_control.ttl_header. // Default: null
 *                 vary?: Param|string|list<scalar|Param|null>,
 *             },
 *         }>,
 *     },
 *     proxy_client?: array{
 *         default?: "varnish"|"nginx"|"symfony"|"cloudflare"|"cloudfront"|"fastly"|"noop"|Param, // If you configure more than one proxy client, you need to specify which client is the default.
 *         varnish?: array{
 *             tags_header?: scalar|Param|null, // HTTP header to use when sending tag invalidation requests to Varnish
 *             header_length?: scalar|Param|null, // Maximum header length when invalidating tags. If there are more tags to invalidate than fit into the header, the invalidation request is split into several requests.
 *             default_ban_headers?: array<string, scalar|Param|null>,
 *             tag_mode?: "ban"|"purgekeys"|Param, // If you can enable the xkey module in Varnish, use the purgekeys mode for more efficient tag handling // Default: "ban"
 *             http?: array{
 *                 servers?: array<string, scalar|Param|null>,
 *                 servers_from_jsonenv?: mixed, // Addresses of the hosts the caching proxy is running on (env var that contains a json array as a string). The values may be hostnames or ips, and with :port if not the default port 80.
 *                 base_url?: scalar|Param|null, // Default host name and optional path for path based invalidation. // Default: null
 *                 http_client?: scalar|Param|null, // Httplug async client service name to use for sending the requests. // Default: null
 *                 request_factory?: scalar|Param|null, // Service name of PSR-17 message factory. // Default: null
 *                 stream_factory?: scalar|Param|null, // Service name of PSR-17 stream factory. // Default: null
 *             },
 *         },
 *         nginx?: array{
 *             purge_location?: scalar|Param|null, // Path to trigger the purge on Nginx for different location purge. // Default: false
 *             http?: array{
 *                 servers?: array<string, scalar|Param|null>,
 *                 servers_from_jsonenv?: mixed, // Addresses of the hosts the caching proxy is running on (env var that contains a json array as a string). The values may be hostnames or ips, and with :port if not the default port 80.
 *                 base_url?: scalar|Param|null, // Default host name and optional path for path based invalidation. // Default: null
 *                 http_client?: scalar|Param|null, // Httplug async client service name to use for sending the requests. // Default: null
 *                 request_factory?: scalar|Param|null, // Service name of PSR-17 message factory. // Default: null
 *                 stream_factory?: scalar|Param|null, // Service name of PSR-17 stream factory. // Default: null
 *             },
 *         },
 *         symfony?: array{
 *             tags_header?: scalar|Param|null, // HTTP header to use when sending tag invalidation requests to Symfony HttpCache // Default: "X-Cache-Tags"
 *             tags_method?: scalar|Param|null, // HTTP method for sending tag invalidation requests to Symfony HttpCache // Default: "PURGETAGS"
 *             header_length?: scalar|Param|null, // Maximum header length when invalidating tags. If there are more tags to invalidate than fit into the header, the invalidation request is split into several requests.
 *             purge_method?: scalar|Param|null, // HTTP method to use when sending purge requests to Symfony HttpCache // Default: "PURGE"
 *             use_kernel_dispatcher?: bool|Param, // Dispatches invalidation requests to the kernel directly instead of executing real HTTP requests. Requires special kernel setup! Refer to the documentation for more information. // Default: false
 *             http?: array{
 *                 servers?: array<string, scalar|Param|null>,
 *                 servers_from_jsonenv?: mixed, // Addresses of the hosts the caching proxy is running on (env var that contains a json array as a string). The values may be hostnames or ips, and with :port if not the default port 80.
 *                 base_url?: scalar|Param|null, // Default host name and optional path for path based invalidation. // Default: null
 *                 http_client?: scalar|Param|null, // Httplug async client service name to use for sending the requests. // Default: null
 *                 request_factory?: scalar|Param|null, // Service name of PSR-17 message factory. // Default: null
 *                 stream_factory?: scalar|Param|null, // Service name of PSR-17 stream factory. // Default: null
 *             },
 *         },
 *         cloudflare?: array{
 *             authentication_token?: scalar|Param|null, // API authorization token, requires Zone.Cache Purge permissions
 *             zone_identifier?: scalar|Param|null, // Identifier for your Cloudflare zone you want to purge the cache for
 *             http?: array{
 *                 servers?: array<string, scalar|Param|null>,
 *                 http_client?: scalar|Param|null, // Httplug async client service name to use for sending the requests. // Default: null
 *             },
 *         },
 *         cloudfront?: array{ // Configure a client to interact with AWS cloudfront. You need to install jean-beru/fos-http-cache-cloudfront to work with cloudfront
 *             distribution_id?: scalar|Param|null, // Identifier for your CloudFront distribution you want to purge the cache for
 *             client?: scalar|Param|null, // AsyncAws\CloudFront\CloudFrontClient client to use // Default: null
 *             configuration?: mixed, // Client configuration from https://async-aws.com/configuration.html // Default: []
 *         },
 *         fastly?: array{ // Configure a client to interact with Fastly.
 *             service_identifier?: scalar|Param|null, // Identifier for your Fastly service account.
 *             authentication_token?: scalar|Param|null, // User token for authentication against Fastly APIs.
 *             soft_purge?: scalar|Param|null, // Boolean for doing soft purges or not on tag & URL purging. Soft purges expires the cache unlike hard purge (removal), and allow grace/stale handling within Fastly VCL. // Default: true
 *             http?: array{
 *                 servers?: array<string, scalar|Param|null>,
 *                 base_url?: scalar|Param|null, // Default host name and optional path for path based invalidation. // Default: "service"
 *                 http_client?: scalar|Param|null, // Httplug async client service name to use for sending the requests. // Default: null
 *             },
 *         },
 *         noop?: bool|Param,
 *     },
 *     cache_manager?: array{ // Configure the cache manager. Needs a proxy_client to be configured.
 *         enabled?: true|false|"auto"|Param, // Allows to disable the invalidation manager. Enabled by default if you configure a proxy client. // Default: "auto"
 *         custom_proxy_client?: scalar|Param|null, // Service name of a custom proxy client to use. With a custom client, generate_url_type defaults to ABSOLUTE_URL and tag support needs to be explicitly enabled. If no custom proxy client is specified, the first proxy client you configured is used.
 *         generate_url_type?: "auto"|1|0|3|2|Param, // Deprecated: Configure the url type on top level to also have it apply to the InvalidationListener in addition to the CacheManager // Set what URLs to generate on invalidate/refresh Route. Auto tries to guess the right mode based on your proxy client. // Default: "auto"
 *     },
 *     tags?: array{
 *         enabled?: true|false|"auto"|Param, // Allows to disable tag support. Enabled by default if you configured the cache manager and have a proxy client that supports tagging. // Default: "auto"
 *         strict?: bool|Param, // Default: false
 *         expression_language?: scalar|Param|null, // Service name of a custom ExpressionLanguage to use. // Default: null
 *         response_header?: scalar|Param|null, // HTTP header that contains cache tags. Defaults to xkey-softpurge for Varnish xkey or X-Cache-Tags otherwise // Default: null
 *         separator?: scalar|Param|null, // Character(s) to use to separate multiple tags. Defaults to " " for Varnish xkey or "," otherwise // Default: null
 *         max_header_value_length?: scalar|Param|null, // If configured the tag header value will be split into multiple response headers of the same name (see "response_header" configuration key) that all do not exceed the configured "max_header_value_length" (recommended is 4KB = 4096) - configure in bytes. // Default: null
 *         rules?: list<array{ // Default: []
 *             match?: array{
 *                 path?: scalar|Param|null, // Request path. // Default: null
 *                 query_string?: scalar|Param|null, // Request query string. // Default: null
 *                 host?: scalar|Param|null, // Request host name. // Default: null
 *                 methods?: Param|string|array<string, scalar|Param|null>,
 *                 ips?: Param|string|array<string, scalar|Param|null>,
 *                 attributes?: array<string, scalar|Param|null>,
 *             },
 *             tags?: list<scalar|Param|null>,
 *             tag_expressions?: list<scalar|Param|null>,
 *         }>,
 *     },
 *     invalidation?: array{
 *         enabled?: true|false|"auto"|Param, // Allows to disable the listener for invalidation. Enabled by default if the cache manager is configured. When disabled, the cache manager is no longer flushed automatically. // Default: "auto"
 *         expression_language?: scalar|Param|null, // Service name of a custom ExpressionLanguage to use. // Default: null
 *         rules?: list<array{ // Default: []
 *             match?: array{
 *                 path?: scalar|Param|null, // Request path. // Default: null
 *                 query_string?: scalar|Param|null, // Request query string. // Default: null
 *                 host?: scalar|Param|null, // Request host name. // Default: null
 *                 methods?: Param|string|array<string, scalar|Param|null>,
 *                 ips?: Param|string|array<string, scalar|Param|null>,
 *                 attributes?: array<string, scalar|Param|null>,
 *             },
 *             routes?: array<string, array{ // Default: []
 *                 ignore_extra_params?: bool|Param, // Default: true
 *             }>,
 *         }>,
 *     },
 *     user_context?: bool|array{ // Listener that returns the request for the user context hash as early as possible.
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         match?: array{
 *             matcher_service?: scalar|Param|null, // Service id of a request matcher that tells whether the request is a context hash request. // Default: "fos_http_cache.user_context.request_matcher"
 *             accept?: scalar|Param|null, // Specify the accept HTTP header used for context hash requests. // Default: "application/vnd.fos.user-context-hash"
 *             method?: scalar|Param|null, // Specify the HTTP method used for context hash requests. // Default: null
 *         },
 *         hash_cache_ttl?: scalar|Param|null, // Cache the response for the hash for the specified number of seconds. Setting this to 0 will not cache those responses at all. // Default: 0
 *         always_vary_on_context_hash?: bool|Param, // Whether to always add the user context hash header name in the response Vary header. // Default: true
 *         user_identifier_headers?: list<scalar|Param|null>,
 *         session_name_prefix?: scalar|Param|null, // Prefix for session cookies. Must match your PHP session configuration. Set to false to ignore the session in user context. // Default: false
 *         user_hash_header?: scalar|Param|null, // Name of the header that contains the hash information for the context. // Default: "X-User-Context-Hash"
 *         role_provider?: bool|Param, // Whether to enable a provider that automatically adds all roles of the current user to the context. // Default: false
 *         logout_handler?: bool|array{
 *             enabled?: true|false|"auto"|Param, // Whether to enable the user context logout handler. // Default: "auto"
 *         },
 *     },
 *     flash_message?: bool|array{ // Activate the flash message listener that puts flash messages into a cookie.
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         name?: scalar|Param|null, // Name of the cookie to set for flashes. // Default: "flashes"
 *         path?: scalar|Param|null, // Cookie path validity. // Default: "/"
 *         host?: scalar|Param|null, // Cookie host name validity. // Default: null
 *         secure?: scalar|Param|null, // Whether the cookie should only be transmitted over a secure HTTPS connection from the client. // Default: false
 *     },
 *     test?: array{
 *         cache_header?: scalar|Param|null, // HTTP cache hit/miss header // Default: "X-Cache"
 *         proxy_server?: array{ // Configure how caching proxy will be run in your tests
 *             default?: "varnish"|"nginx"|Param, // If you configure more than one proxy server, specify which client is the default.
 *             varnish?: array{
 *                 config_file?: scalar|Param|null,
 *                 binary?: scalar|Param|null, // Default: "varnishd"
 *                 port?: int|Param, // Default: 6181
 *                 ip?: scalar|Param|null, // Default: "127.0.0.1"
 *             },
 *             nginx?: array{
 *                 config_file?: scalar|Param|null,
 *                 binary?: scalar|Param|null, // Default: "nginx"
 *                 port?: int|Param, // Default: 8080
 *                 ip?: scalar|Param|null, // Default: "127.0.0.1"
 *             },
 *         },
 *     },
 *     debug?: bool|array{
 *         enabled?: bool|Param, // Whether to send a debug header with the response to trigger a caching proxy to send debug information. If not set, defaults to kernel.debug. // Default: true
 *         header?: scalar|Param|null, // The header to send if debug is true. // Default: "X-Cache-Debug"
 *     },
 * }
 * @psalm-type SuluAdminConfig = array{
 *     name?: scalar|Param|null, // Default: "Sulu Admin"
 *     email?: scalar|Param|null, // Default: ""
 *     user_data_service?: scalar|Param|null, // Default: "sulu_security.user_manager"
 *     resources?: array<string, array{ // Default: []
 *         routes?: array{
 *             list?: scalar|Param|null,
 *             detail?: scalar|Param|null,
 *             prefill?: scalar|Param|null, // Name of a GET route returning the JSON data used to prefill the form when a new resource is created.
 *         },
 *         views?: array{
 *             list?: scalar|Param|null,
 *             detail?: scalar|Param|null,
 *         },
 *         security_context?: scalar|Param|null,
 *         security_class?: scalar|Param|null,
 *     }>,
 *     collaboration?: array{
 *         enabled?: bool|Param, // Default: false
 *         interval?: scalar|Param|null, // The seconds between the keep alive messages for the collaboration feature // Default: 20
 *         threshold?: scalar|Param|null, // The time after which a collabaration without keep alive signal is terminated // Default: 60
 *     },
 *     forms?: array{
 *         directories?: list<scalar|Param|null>,
 *     },
 *     templates?: array<string, array{ // Default: []
 *         default_type?: scalar|Param|null, // Default: null
 *         directories?: array<string, scalar|Param|null>,
 *     }>,
 *     lists?: array{
 *         directories?: list<scalar|Param|null>,
 *     },
 *     text_editor?: array{
 *         content_locales?: list<scalar|Param|null>,
 *         configs?: array<string, array{ // Default: []
 *             enter_mode?: "p"|"br"|Param, // Whether the editor produces paragraphs or line breaks // Default: "p"
 *             tags?: array<string, bool|Param>,
 *             attributes?: array<string, bool|Param>,
 *         }>,
 *     },
 *     icon_sets?: array<string, scalar|Param|null>,
 *     field_type_options?: array{
 *         selection?: array<string, array{ // Default: []
 *             default_type?: scalar|Param|null,
 *             resource_key?: scalar|Param|null,
 *             view?: array{
 *                 name?: scalar|Param|null,
 *                 result_to_view?: list<scalar|Param|null>,
 *                 result_to_view_name?: list<scalar|Param|null>,
 *             },
 *             types?: array{
 *                 auto_complete?: array{
 *                     allow_add?: bool|Param, // Default: false
 *                     id_property?: scalar|Param|null, // Default: "id"
 *                     display_property?: scalar|Param|null,
 *                     filter_parameter?: scalar|Param|null,
 *                     search_properties?: list<scalar|Param|null>,
 *                 },
 *                 list?: array{
 *                     adapter?: scalar|Param|null,
 *                     list_key?: scalar|Param|null,
 *                 },
 *                 list_overlay?: array{
 *                     adapter?: scalar|Param|null,
 *                     list_key?: scalar|Param|null,
 *                     display_properties?: list<scalar|Param|null>,
 *                     icon?: scalar|Param|null,
 *                     label?: scalar|Param|null,
 *                     overlay_title?: scalar|Param|null,
 *                 },
 *             },
 *         }>,
 *         single_selection?: array<string, array{ // Default: []
 *             default_type?: scalar|Param|null,
 *             resource_key?: scalar|Param|null,
 *             view?: array{
 *                 name?: scalar|Param|null,
 *                 result_to_view?: list<scalar|Param|null>,
 *                 result_to_view_name?: list<scalar|Param|null>,
 *             },
 *             types?: array{
 *                 auto_complete?: array{
 *                     display_property?: scalar|Param|null,
 *                     search_properties?: list<scalar|Param|null>,
 *                 },
 *                 list_overlay?: array{
 *                     adapter?: scalar|Param|null,
 *                     detail_options?: list<scalar|Param|null>,
 *                     list_key?: scalar|Param|null,
 *                     display_properties?: list<scalar|Param|null>,
 *                     icon?: scalar|Param|null,
 *                     empty_text?: scalar|Param|null,
 *                     overlay_title?: scalar|Param|null,
 *                 },
 *                 single_select?: array{
 *                     display_property?: scalar|Param|null,
 *                     id_property?: scalar|Param|null,
 *                     overlay_title?: scalar|Param|null,
 *                 },
 *             },
 *         }>,
 *     },
 * }
 * @psalm-type SuluPersistenceConfig = array{
 *     legacy_length?: bool|Param, // Default: false
 * }
 * @psalm-type SuluContactConfig = array{
 *     defaults?: array{
 *         phoneType?: scalar|Param|null, // Default: "1"
 *         phoneTypeMobile?: scalar|Param|null, // Default: "3"
 *         phoneTypeIsdn?: scalar|Param|null, // Default: "1"
 *         emailType?: scalar|Param|null, // Default: "1"
 *         addressType?: scalar|Param|null, // Default: "1"
 *         urlType?: scalar|Param|null, // Default: "1"
 *         faxType?: scalar|Param|null, // Default: "1"
 *         socialMediaProfileType?: scalar|Param|null, // Default: "1"
 *         country?: scalar|Param|null, // Default: "AT"
 *     },
 *     form?: array{
 *         contact?: array{
 *             category_root?: scalar|Param|null, // Default: null
 *         },
 *         account?: array{
 *             category_root?: scalar|Param|null, // Default: null
 *         },
 *     },
 *     form_of_address?: array<string, array{ // Default: {"male":{"id":0,"name":"male","translation":"contact.contacts.formOfAddress.male"},"female":{"id":1,"name":"female","translation":"contact.contacts.formOfAddress.female"}}
 *         id?: scalar|Param|null,
 *         name?: scalar|Param|null,
 *         translation?: scalar|Param|null,
 *     }>,
 *     objects?: array{
 *         contact?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\ContactBundle\\Entity\\Contact"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\ContactBundle\\Entity\\ContactRepository"
 *         },
 *         account?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\ContactBundle\\Entity\\Account"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\ContactBundle\\Entity\\AccountRepository"
 *         },
 *     },
 * }
 * @psalm-type SuluMediaConfig = array{
 *     adapter?: scalar|Param|null, // Default: "auto"
 *     content_locales?: list<scalar|Param|null>,
 *     validity?: bool|Param, // Shows the optional "Validity From" and "Validity To" fields in the media details of the admin. The dates are informational only, they do not affect how long a media is available, and the API accepts and returns them regardless of this option. // Default: false
 *     classifications?: array<string, scalar|Param|null>,
 *     image_format_files?: list<scalar|Param|null>,
 *     system_collections?: array<string, array{ // Default: []
 *         meta_title?: list<scalar|Param|null>,
 *         collections?: array<string, array{ // Default: []
 *             meta_title?: list<scalar|Param|null>,
 *         }>,
 *     }>,
 *     ghost_script?: array{
 *         path?: scalar|Param|null, // Default: "gs"
 *     },
 *     upload?: array{
 *         max_filesize?: int|Param, // Default: 256
 *         blocked_file_types?: list<scalar|Param|null>,
 *     },
 *     format_manager?: array{
 *         parallel_image_generation?: array{
 *             limit?: int|Param, // Maximum number of images generated at the same time by HTTP requests, null means no limit. Requires symfony/semaphore and the framework "semaphore" configuration. // Default: null
 *         },
 *         response_headers?: list<scalar|Param|null>,
 *         default_imagine_options?: list<scalar|Param|null>,
 *         mime_types?: list<scalar|Param|null>,
 *         types?: list<array{ // Default: [{"type":"document","mimeTypes":["*"]},{"type":"image","mimeTypes":["image/*"]},{"type":"video","mimeTypes":["video/*"]},{"type":"audio","mimeTypes":["audio/*"]}]
 *             type?: scalar|Param|null,
 *             mimeTypes?: list<scalar|Param|null>,
 *         }>,
 *     },
 *     format_cache?: array{
 *         path?: scalar|Param|null, // Default: "%kernel.project_dir%/public/uploads/media"
 *         save_image?: bool|Param, // Default: true
 *         segments?: scalar|Param|null, // Default: 10
 *     },
 *     disposition_type?: array{
 *         default?: "inline"|"attachment"|Param, // Default: "attachment"
 *         mime_types_inline?: list<scalar|Param|null>,
 *         mime_types_attachment?: list<scalar|Param|null>,
 *     },
 *     routing?: array{
 *         media_proxy_path?: scalar|Param|null, // Default: "/uploads/media/{slug}"
 *         media_download_path?: scalar|Param|null, // Default: "/media/{id}/download/{slug}"
 *         media_download_path_admin?: scalar|Param|null, // Default: "/admin/media/{id}/download/{slug}"
 *     },
 *     ffmpeg?: array{
 *         ffmpeg_binary?: scalar|Param|null,
 *         ffprobe_binary?: scalar|Param|null,
 *         binary_timeout?: scalar|Param|null, // Default: 60
 *         threads_count?: scalar|Param|null, // Default: 4
 *     },
 *     objects?: array{
 *         media?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\MediaBundle\\Entity\\Media"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\MediaBundle\\Entity\\MediaRepository"
 *         },
 *     },
 *     storage?: array{
 *         flysystem_service?: scalar|Param|null, // Service to use for storing media. // Default: "default.storage"
 *         segments?: int|Param, // Default: 10
 *     },
 * }
 * @psalm-type SuluSecurityConfig = array{
 *     system?: scalar|Param|null, // Deprecated: The system option is deprecated and will be removed. Setting this option in the admin context will break the permissions registered by the bundles. // Default: "Sulu"
 *     checker?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     password_policy?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         pattern?: scalar|Param|null, // Default: ".{8,}"
 *         info_translation_key?: scalar|Param|null, // Default: "sulu_security.password_policy_information"
 *     },
 *     single_sign_on?: array{
 *         providers?: array<string, array{ // Default: []
 *             dsn?: scalar|Param|null,
 *             default_role_key?: scalar|Param|null,
 *         }>,
 *     },
 *     two_factor?: array{
 *         email?: array{
 *             template?: scalar|Param|null, // Default: "@SuluSecurity/mail_templates/two_factor"
 *         },
 *         force?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             pattern?: scalar|Param|null, // Default: "(.+)"
 *             setup?: bool|Param, // Let the user choose and activate a method instead of defaulting to "email". Enabled automatically if the "email" method is not available. // Default: false
 *         },
 *     },
 *     reset_password?: array{
 *         mail?: array{
 *             token_send_limit?: int|Param, // Default: 3
 *             sender?: scalar|Param|null, // Default: ""
 *             subject?: scalar|Param|null, // Default: "sulu_security.reset_mail_subject"
 *             template?: scalar|Param|null, // Default: "@SuluSecurity/mail_templates/reset_password.html.twig"
 *             translation_domain?: scalar|Param|null, // Default: "admin"
 *         },
 *     },
 *     objects?: array{
 *         user?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\User"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\UserRepository"
 *         },
 *         role?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\Role"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\RoleRepository"
 *         },
 *         role_setting?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\RoleSetting"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\RoleSettingRepository"
 *         },
 *         access_control?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\AccessControl"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\SecurityBundle\\Entity\\AccessControlRepository"
 *         },
 *     },
 * }
 * @psalm-type SuluCategoryConfig = array{
 *     objects?: array{
 *         category?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\CategoryBundle\\Entity\\Category"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\CategoryBundle\\Entity\\CategoryRepository"
 *         },
 *         category_translation?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\CategoryBundle\\Entity\\CategoryTranslation"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\CategoryBundle\\Entity\\CategoryTranslationRepository"
 *         },
 *         keyword?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\CategoryBundle\\Entity\\Keyword"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\CategoryBundle\\Entity\\KeywordRepository"
 *         },
 *     },
 * }
 * @psalm-type SuluTagConfig = array{
 *     objects?: array{
 *         tag?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\TagBundle\\Entity\\Tag"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\TagBundle\\Entity\\TagRepository"
 *         },
 *     },
 * }
 * @psalm-type SuluWebsiteConfig = array{
 *     analytics?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *     },
 *     segments?: array{
 *         switch_url?: scalar|Param|null, // Default: "/_sulu_segment_switch"
 *         cookie?: scalar|Param|null, // Default: "_ss"
 *         header?: scalar|Param|null, // Default: "X-Sulu-Segment"
 *     },
 *     twig?: array{
 *         navigation?: array{
 *             cache_lifetime?: scalar|Param|null, // Default: 1
 *         },
 *         content?: array{
 *             cache_lifetime?: scalar|Param|null, // Default: 1
 *         },
 *         sitemap?: array{
 *             cache_lifetime?: scalar|Param|null, // Default: 3600
 *         },
 *     },
 *     sitemap?: array{
 *         dump_dir?: scalar|Param|null, // Default: "%sulu.cache_dir%/sitemaps"
 *     },
 *     default_locale?: array{
 *         provider_service_id?: scalar|Param|null, // Default: "sulu_website.default_locale.portal_provider"
 *     },
 *     objects?: array{
 *         analytics?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\WebsiteBundle\\Entity\\Analytics"
 *             repository?: scalar|Param|null, // Default: "Sulu\\Bundle\\WebsiteBundle\\Entity\\AnalyticsRepository"
 *         },
 *     },
 * }
 * @psalm-type SuluLocationConfig = array{
 *     geolocator?: "nominatim"|"google"|"mapquest"|Param, // Default: "nominatim"
 *     geolocators?: array{
 *         nominatim?: array{
 *             api_key?: scalar|Param|null, // Default: ""
 *             endpoint?: scalar|Param|null, // Default: "https://nominatim.openstreetmap.org/search"
 *         },
 *         google?: array{
 *             api_key?: scalar|Param|null, // Default: ""
 *         },
 *         mapquest?: array{
 *             api_key?: scalar|Param|null, // Default: ""
 *             endpoint?: scalar|Param|null, // Default: "https://www.mapquestapi.com/geocoding/v1/address"
 *         },
 *     },
 * }
 * @psalm-type SuluHttpCacheConfig = array{
 *     tags?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *     },
 *     cache?: array{
 *         max_age?: int|Param, // Default: 240
 *         shared_max_age?: int|Param, // Default: 240
 *     },
 *     proxy_client?: array{
 *         noop?: bool|Param,
 *         symfony?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             servers?: Param|string|array<string, scalar|Param|null>,
 *             base_url?: scalar|Param|null, // Default host name and optional path for path based invalidation. // Default: null
 *         },
 *         varnish?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             servers?: Param|string|array<string, scalar|Param|null>,
 *             base_url?: scalar|Param|null, // Default host name and optional path for path based invalidation. // Default: null
 *             tag_mode?: "ban"|"purgekeys"|Param, // Use the purgekeys mode for more efficient tag handling, if your Varnish server supports the xkey module // Default: "ban"
 *             tags_header?: scalar|Param|null, // HTTP header to use when sending tag invalidation requests to Varnish
 *         },
 *     },
 *     debug?: bool|array{
 *         enabled?: bool|Param, // Whether to send a debug header with the response to trigger a caching proxy to send debug information. If not set, defaults to kernel.debug. // Default: true
 *     },
 * }
 * @psalm-type SuluMarkupConfig = array{
 *     link_tag?: array{
 *         provider_attribute?: scalar|Param|null, // Default: null
 *     },
 * }
 * @psalm-type MassiveBuildConfig = array{
 *     command_class?: scalar|Param|null, // Default: "Massive\\Bundle\\BuildBundle\\Command\\BuildCommand"
 *     targets?: array<string, array{ // Default: []
 *         dependencies?: array<string, list<scalar|Param|null>>,
 *     }>,
 * }
 * @psalm-type WebProfilerConfig = array{
 *     toolbar?: bool|array{ // Profiler toolbar configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         ajax_replace?: bool|Param, // Replace toolbar on AJAX requests // Default: false
 *     },
 *     intercept_redirects?: bool|Param, // Resolved at compile time // Default: false
 *     excluded_ajax_paths?: scalar|Param|null, // Default: "^/((index|app(_[\\w]+)?)\\.php/)?_wdt"
 * }
 * @psalm-type SuluTestConfig = array{
 *     enable_test_user_provider?: bool|Param, // Default: false
 * }
 * @psalm-type DebugConfig = array{
 *     max_items?: int|Param, // Max number of displayed items past the first level, -1 means no limit. // Default: 2500
 *     min_depth?: int|Param, // Minimum tree depth to clone all the items, 1 is default. // Default: 1
 *     max_string_length?: int|Param, // Max length of displayed strings, -1 means no limit. // Default: -1
 *     dump_destination?: scalar|Param|null, // A stream URL where dumps should be written to. // Resolved at compile time // Default: null
 *     theme?: "dark"|"light"|Param, // Changes the color of the dump() output when rendered directly on the templating. "dark" (default) or "light". // Default: "dark"
 * }
 * @psalm-type SecurityConfig = array{
 *     access_denied_url?: scalar|Param|null, // Default: null
 *     recent_authentication_lifetime?: int|Param, // Number of seconds an interactive authentication keeps granting IS_AUTHENTICATED_RECENTLY. Use it to make sensitive actions require the user to authenticate again. // Default: 7200
 *     very_recent_authentication_lifetime?: int|Param, // Number of seconds an interactive authentication keeps granting IS_AUTHENTICATED_VERY_RECENTLY, a stricter bar than IS_AUTHENTICATED_RECENTLY for the most sensitive actions. // Default: 300
 *     session_fixation_strategy?: "none"|"migrate"|"invalidate"|Param, // Default: "migrate"
 *     expose_security_errors?: value-of<\Symfony\Component\Security\Http\Authentication\ExposeSecurityLevel>|\Symfony\Component\Security\Http\Authentication\ExposeSecurityLevel|Param, // Resolved at compile time // Default: "none"
 *     erase_credentials?: bool|Param, // Deprecated: Setting the "security.erase_credentials.erase_credentials" configuration option is deprecated. It will be removed in Symfony 9.0, as the "eraseCredentials()" method was removed in Symfony 8.0. // Default: true
 *     access_decision_manager?: array{
 *         strategy?: "affirmative"|"consensus"|"unanimous"|"priority"|Param, // Resolved at compile time
 *         service?: scalar|Param|null, // Resolved at compile time
 *         strategy_service?: scalar|Param|null, // Resolved at compile time
 *         allow_if_all_abstain?: bool|Param, // Resolved at compile time // Default: false
 *         allow_if_equal_granted_denied?: bool|Param, // Resolved at compile time // Default: true
 *     },
 *     password_hashers?: array<string, Param|string|array{ // Default: []
 *         algorithm?: scalar|Param|null, // Resolved at compile time
 *         migrate_from?: Param|string|list<scalar|Param|null>,
 *         hash_algorithm?: scalar|Param|null, // Name of hashing algorithm for PBKDF2 (i.e. sha256, sha512, etc..) See hash_algos() for a list of supported algorithms. // Default: "sha512"
 *         key_length?: scalar|Param|null, // Default: 40
 *         ignore_case?: bool|Param, // Default: false
 *         encode_as_base64?: bool|Param, // Default: true
 *         iterations?: scalar|Param|null, // Default: 5000
 *         cost?: int|Param, // Defaults to the lowest value bcrypt accepts when "framework.test" is enabled. // Default: null
 *         memory_cost?: scalar|Param|null, // Defaults to the lowest value argon2 accepts when "framework.test" is enabled. // Resolved at compile time // Default: null
 *         time_cost?: scalar|Param|null, // Defaults to the lowest value argon2 accepts when "framework.test" is enabled. // Default: null
 *         id?: scalar|Param|null, // Resolved at compile time
 *     }>,
 *     providers?: array<string, array{ // Default: []
 *         id?: scalar|Param|null, // Resolved at compile time
 *         chain?: array{
 *             providers?: Param|string|list<scalar|Param|null>,
 *         },
 *         entity?: array{
 *             class?: scalar|Param|null, // The full entity class name of your user class.
 *             property?: scalar|Param|null, // Default: null
 *             manager_name?: scalar|Param|null, // Default: null
 *         },
 *         memory?: array{
 *             users?: array<string, array{ // Default: []
 *                 password?: scalar|Param|null, // Default: null
 *                 roles?: Param|string|list<scalar|Param|null>,
 *             }>,
 *         },
 *         ldap?: array{
 *             service?: scalar|Param|null, // Resolved at compile time
 *             base_dn?: scalar|Param|null,
 *             search_dn?: scalar|Param|null, // Default: null
 *             search_password?: scalar|Param|null, // Default: null
 *             extra_fields?: list<scalar|Param|null>,
 *             default_roles?: Param|string|list<scalar|Param|null>,
 *             role_fetcher?: scalar|Param|null, // Resolved at compile time // Default: null
 *             uid_key?: scalar|Param|null, // Default: "sAMAccountName"
 *             filter?: scalar|Param|null, // Default: "({uid_key}={user_identifier})"
 *             password_attribute?: scalar|Param|null, // Default: null
 *         },
 *         oidc?: array{
 *             enabled?: bool|Param, // Internal marker; the OIDC provider has no configuration options. // Default: true
 *             ...<string, mixed>
 *         },
 *     }>,
 *     firewalls?: array<string, array{ // Default: []
 *         pattern?: scalar|Param|null, // Resolved at compile time
 *         host?: scalar|Param|null,
 *         methods?: Param|string|list<scalar|Param|null>,
 *         security?: bool|Param, // Resolved at compile time // Default: true
 *         user_checker?: scalar|Param|null, // The UserChecker to use when authenticating users in this firewall. // Resolved at compile time // Default: "security.user_checker"
 *         user_checker_on_refresh?: bool|Param, // Whether to run this firewall's UserChecker again when the user is refreshed from the session, so that an account disabled during the session is rejected on the next request. It then runs on every request of this firewall, so enable it only if that checker is safe to call that often. // Resolved at compile time // Default: false
 *         request_matcher?: scalar|Param|null, // Resolved at compile time
 *         access_denied_url?: scalar|Param|null,
 *         access_denied_handler?: scalar|Param|null, // Resolved at compile time
 *         entry_point?: scalar|Param|null, // An enabled authenticator name or a service id that implements "Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface". // Resolved at compile time
 *         entry_point_path?: scalar|Param|null, // A path, an absolute URL or a route name to redirect anonymous users to when they need to authenticate.
 *         re_authentication_entry_point?: scalar|Param|null, // An enabled authenticator name or a service id implementing "Symfony\Component\Security\Http\EntryPoint\ReAuthenticationEntryPointInterface", started when the vote denying access asks for a re-authentication. Defaults to the firewall entry point when it implements this interface. // Resolved at compile time
 *         provider?: scalar|Param|null, // Resolved at compile time
 *         stateless?: bool|Param, // Resolved at compile time // Default: false
 *         lazy?: bool|Param, // Resolved at compile time // Default: false
 *         context?: scalar|Param|null, // Resolved at compile time
 *         logout?: array{
 *             enable_csrf?: bool|Param|null, // Resolved at compile time // Default: null
 *             csrf_token_id?: scalar|Param|null, // Default: "logout"
 *             csrf_parameter?: scalar|Param|null, // Default: "_csrf_token"
 *             csrf_token_manager?: scalar|Param|null, // Resolved at compile time
 *             path?: scalar|Param|null, // Resolved at compile time // Default: "/logout"
 *             target?: scalar|Param|null, // Default: "/"
 *             invalidate_session?: bool|Param, // Resolved at compile time // Default: true
 *             clear_site_data?: Param|string|list<"*"|"cache"|"cookies"|"storage"|"clientHints"|"executionContexts"|"prefetchCache"|"prerenderCache"|Param>,
 *             delete_cookies?: Param|string|array<string, array{ // Default: []
 *                 path?: scalar|Param|null, // Default: null
 *                 domain?: scalar|Param|null, // Default: null
 *                 secure?: scalar|Param|null, // Default: false
 *                 samesite?: scalar|Param|null, // Default: null
 *                 partitioned?: scalar|Param|null, // Default: false
 *             }>,
 *         },
 *         switch_user?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             parameter?: scalar|Param|null, // Default: "_switch_user"
 *             role?: scalar|Param|null, // Default: "ROLE_ALLOWED_TO_SWITCH"
 *             target_route?: scalar|Param|null, // Default: null
 *             path?: scalar|Param|null, // Restrict user switching to this path (a path or route name). Declaring the route POST-only is up to the application. The parameter is no longer read from the request headers in this mode. // Default: null
 *             enable_csrf?: bool|Param|null, // Resolved at compile time // Default: null
 *             csrf_token_id?: scalar|Param|null, // Default: "switch_user"
 *             csrf_parameter?: scalar|Param|null, // Default: "_csrf_token"
 *             csrf_token_manager?: scalar|Param|null, // Resolved at compile time
 *         },
 *         required_badges?: list<scalar|Param|null>,
 *         custom_authenticators?: list<scalar|Param|null>,
 *         login_throttling?: array{
 *             limiter?: scalar|Param|null, // A service id implementing "Symfony\Component\HttpFoundation\RateLimiter\RequestRateLimiterInterface". // Resolved at compile time
 *             max_attempts?: int|Param, // Resolved at compile time // Default: 5
 *             interval?: scalar|Param|null, // Default: "1 minute"
 *             lock_factory?: scalar|Param|null, // The service ID of the lock factory used by the login rate limiter ("auto" to use the default one when the Lock component is configured, or null to disable locking). // Resolved at compile time // Default: "auto"
 *             cache_pool?: string|Param, // The cache pool to use for storing the limiter state // Resolved at compile time // Default: "cache.rate_limiter"
 *             storage_service?: string|Param, // The service ID of a custom storage implementation, this precedes any configured "cache_pool" // Resolved at compile time // Default: null
 *         },
 *         x509?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             user?: scalar|Param|null, // Default: "SSL_CLIENT_S_DN_Email"
 *             credentials?: scalar|Param|null, // Default: "SSL_CLIENT_S_DN"
 *             user_identifier?: scalar|Param|null, // Default: "emailAddress"
 *         },
 *         remote_user?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             user?: scalar|Param|null, // Default: "REMOTE_USER"
 *         },
 *         login_link?: array{
 *             check_route?: scalar|Param|null, // Route that will validate the login link - e.g. "app_login_link_verify".
 *             check_post_only?: scalar|Param|null, // If true, only HTTP POST requests to "check_route" will be handled by the authenticator. // Default: false
 *             signature_properties?: list<scalar|Param|null>,
 *             lifetime?: int|Param, // The lifetime of the login link in seconds. // Default: 600
 *             max_uses?: int|Param, // Max number of times a login link can be used - null means unlimited within lifetime. // Default: null
 *             used_link_cache?: scalar|Param|null, // Cache service id used to expired links of max_uses is set. // Resolved at compile time
 *             success_handler?: scalar|Param|null, // A service id that implements Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface. // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // A service id that implements Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface. // Resolved at compile time
 *             provider?: scalar|Param|null, // The user provider to load users from. // Resolved at compile time
 *             secret?: Param|string|list<scalar|Param|null>,
 *             always_use_default_target_path?: bool|Param, // Default: false
 *             default_target_path?: scalar|Param|null, // Default: "/"
 *             login_path?: scalar|Param|null, // Default: "/login"
 *             target_path_parameter?: scalar|Param|null, // Default: "_target_path"
 *             use_referer?: bool|Param, // Default: false
 *             failure_path?: scalar|Param|null, // Default: null
 *             failure_forward?: bool|Param, // Default: false
 *             failure_path_parameter?: scalar|Param|null, // Default: "_failure_path"
 *         },
 *         oidc_login?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             remember_me?: bool|Param, // Deprecated: Setting the "security.firewalls..oidc_login.remember_me.remember_me" configuration option has no effect and is deprecated. It will be removed in Symfony 9.0. // Default: true
 *             success_handler?: scalar|Param|null, // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // Resolved at compile time
 *             check_path?: scalar|Param|null, // The firewall path where the OIDC provider redirects after authentication. Must match a redirect URI registered with the provider. A route is declared for this path by the "security.route_loader" service, which the application must import. A route name is accepted too, in which case no route is declared for it. // Resolved at compile time // Default: "/oidc/callback"
 *             use_forward?: bool|Param, // Resolved at compile time // Default: false
 *             login_path?: scalar|Param|null, // Default: "/login"
 *             always_use_default_target_path?: bool|Param, // Default: false
 *             default_target_path?: scalar|Param|null, // Default: "/"
 *             target_path_parameter?: scalar|Param|null, // Default: "_target_path"
 *             use_referer?: bool|Param, // Default: false
 *             failure_path?: scalar|Param|null, // Default: null
 *             failure_forward?: bool|Param, // Default: false
 *             failure_path_parameter?: scalar|Param|null, // Default: "_failure_path"
 *             provider_uri?: scalar|Param|null, // The OIDC Issuer URL (e.g. "https://accounts.example.com"). Used for .well-known/openid-configuration discovery unless "discovery_uri" is set.
 *             discovery_uri?: scalar|Param|null, // Absolute URL of the discovery document. The "issuer" it announces is still checked against "provider_uri". // Default: null
 *             http_client?: scalar|Param|null, // The id of the HttpClient service every call to the provider is made with: discovery, JWKS, token and UserInfo endpoints. Defaults to "http_client". A scoped client must scope the discovery host and every host the provider announces. // Resolved at compile time // Default: null
 *             client_id?: scalar|Param|null, // The OIDC client identifier.
 *             client_certificate?: Param|string|array{ // The TLS client certificate presented to the token and UserInfo endpoints.
 *                 certificate?: scalar|Param|null, // Path to the PEM file of the certificate.
 *                 key?: scalar|Param|null, // Path to the PEM file of the private key, when not in the certificate file. // Default: null
 *                 passphrase?: scalar|Param|null, // Passphrase of the private key. // Default: null
 *             },
 *             client_authentication?: Param|string|array{ // How the client authenticates at the token endpoint, which RFC 7591, Section 2 names in its "token_endpoint_auth_method" metadata. Set the method Symfony ships with its parameters, or the id of a service implementing "Symfony\Component\Security\Http\OAuth2\ClientAuthentication\ClientAuthenticationInterface" for a scheme it does not. Exactly one of them.
 *                 client_secret_basic?: scalar|Param|null, // Send the client secret as HTTP Basic credentials, the "client_secret_basic" method of RFC 6749, Section 2.3.1, which the RFC recommends. Takes the client secret.
 *                 client_secret_post?: scalar|Param|null, // Send the client secret in the body of the token request, the "client_secret_post" method of RFC 6749, Section 2.3.1. Takes the client secret. Use it for the providers that support nothing else.
 *                 none?: bool|Param, // Declare a public client (a SPA, a mobile or a native application), which holds no secret and relies on PKCE to protect the code exchange. It can disable neither PKCE nor the ID token signature check.
 *                 client_secret_jwt?: Param|string|array{ // Authenticate with a JWT assertion keyed with the client secret, the "client_secret_jwt" method of OIDC Core 1.0, Section 9. The secret keys an HMAC and is never sent, but the provider holds it too and could sign an assertion in the name of the client: prefer "private_key_jwt", which nobody but the client can sign. Takes the client secret, or a mapping to also set "algorithm" and "lifetime".
 *                     secret?: scalar|Param|null, // The client secret, whose octets key the HMAC. It must be at least as long as the digest the algorithm produces, which RFC 7518, Section 3.2 requires and the algorithm itself checks: 32 bytes for "HS256", 48 for "HS384", 64 for "HS512".
 *                     algorithm?: "HS256"|"HS384"|"HS512"|Param, // The MAC algorithm the assertion is signed with, which must be one your provider announces in "token_endpoint_auth_signing_alg_values_supported". // Default: "HS256"
 *                     lifetime?: int|Param, // How long an assertion is valid, in seconds. It is built for one request and sent right away, so keep it short: it is the window a provider that does not track the "jti" would accept a captured assertion in. // Default: 60
 *                     audience?: "issuer"|"token_endpoint"|Param, // The audience of the assertion: the issuer of the provider, or its token endpoint for a provider that refuses the issuer. // Resolved at compile time // Default: "issuer"
 *                 },
 *                 private_key_jwt?: Param|string|array{ // Authenticate with a JWT assertion signed with the private key of the client, the "private_key_jwt" method of OIDC Core 1.0, Section 9, and the one FAPI 2.0 asks for. The provider only holds the public half, registered as the client "jwks" or fetched from its "jwks_uri", so it learns nothing it could authenticate as the client with.
 *                     key?: scalar|Param|null, // JSON-encoded JWK of the private key the assertion is signed with. Give it a "kid" when the client publishes several keys, so that the provider knows which one verifies the signature without trying them all.
 *                     algorithm?: "RS256"|"RS384"|"RS512"|"ES256"|"ES384"|"ES512"|"PS256"|"PS384"|"PS512"|Param, // The signature algorithm the assertion is signed with, which must be one your provider announces in "token_endpoint_auth_signing_alg_values_supported". FAPI 2.0 asks for "PS256" or "ES256". // Default: "RS256"
 *                     lifetime?: int|Param, // How long an assertion is valid, in seconds. It is built for one request and sent right away, so keep it short: it is the window a provider that does not track the "jti" would accept a captured assertion in. // Default: 60
 *                     audience?: "issuer"|"token_endpoint"|Param, // The audience of the assertion: the issuer of the provider, or its token endpoint for a provider that refuses the issuer. // Resolved at compile time // Default: "issuer"
 *                 },
 *                 tls_client_auth?: bool|Param, // Authenticate with "client_certificate", issued by a certificate authority.
 *                 self_signed_tls_client_auth?: bool|Param, // Authenticate with "client_certificate", self-signed.
 *                 id?: scalar|Param|null, // The id of a service implementing "ClientAuthenticationInterface", for a scheme Symfony does not ship. The method it reports is only known once it is built, so the rules a public client cannot bend are then checked when a login starts on this firewall instead of while the container compiles. // Resolved at compile time
 *             },
 *             dpop?: Param|string|array{ // Binds the tokens the provider issues to a key held by this client (DPoP); a token the provider did not bind is refused.
 *                 key?: scalar|Param|null, // The private key the proofs are signed with, as a JSON-encoded JWK.
 *                 algorithm?: "ES256"|"ES384"|"ES512"|"PS256"|"PS384"|"PS512"|"RS256"|"RS384"|"RS512"|Param, // The algorithm the proofs are signed with, among the "dpop_signing_alg_values_supported" of the provider. // Default: "ES256"
 *             },
 *             scope?: list<scalar|Param|null>,
 *             start_path?: scalar|Param|null, // The path where the route loader declares a route that starts the flow by redirecting to the provider; link to it e.g. from the login page of a firewall offering several ways to log in. A route name is accepted too, in which case no route is declared for it. // Resolved at compile time // Default: "/oidc/start"
 *             discovery_cache_ttl?: int|Param, // TTL in seconds for caching the OIDC discovery configuration, and for the provider JWKS when it advertises no cache lifetime itself. // Default: 3600
 *             allowed_time_drift?: int|Param, // Allowed clock skew in seconds when validating ID token time claims. // Default: 0
 *             user_data_source?: "userinfo"|"id_token"|Param, // Where the user claims are read from: "userinfo" (default) fetches them from the UserInfo endpoint; "id_token" reads them from the validated ID token instead, for providers that put the requested claims there, some of which expose no UserInfo endpoint at all, which is then not required to be announced. // Resolved at compile time // Default: "userinfo"
 *             user_identifier_claim?: scalar|Param|null, // The claim the user identifier is read from. "sub" (default) is the only claim OIDC guarantees stable and unique for the user. Only pick another claim, e.g. "email", when the provider guarantees its value unique, verified and stable too: whoever controls the value of that claim at the provider owns the matching account here. // Default: "sub"
 *             id_token_signature?: array{
 *                 required?: bool|Param, // When true (default), the ID token signature is verified against the provider JWKS. Setting it to false decodes the ID token without verifying it, which OIDC Core 1.0, Section 3.1.3.7, item 6 only allows because the token comes from the token endpoint over TLS: it is then only as safe as the TLS verification of the HTTP client used for that request, so never turn it off with a client configured with "verify_peer: false" or "verify_host: false", nor behind a TLS-terminating proxy. A public client, whose "client_authentication" reports the "none" method, cannot turn it off at all. // Resolved at compile time // Default: true
 *                 algorithms?: list<scalar|Param|null>,
 *                 enforce_key_usage_verification?: bool|Param, // When enabled (default), only keys explicitly designated for signature (via "use":"sig" or a "key_ops" entry containing "sign"/"verify") are accepted. When disabled, keys without any usage designation are also accepted; keys explicitly restricted to encryption are still rejected. // Default: true
 *             },
 *             pkce?: array{
 *                 enabled?: bool|Param, // Whether to use PKCE (Proof Key for Code Exchange, RFC 7636), which any current provider should support; only disable it for one that rejects the "code_challenge" parameter. A public client, whose "client_authentication" reports the "none" method, cannot disable it at all. // Default: true
 *                 method?: "S256"|"plain"|Param, // The PKCE code challenge method. RFC 7636, Section 4.2 mandates "S256" for every client able to compute it, so only ever pick "plain" for a provider that supports nothing else. // Default: "S256"
 *             },
 *             max_age?: int|Param, // Maximum elapsed seconds since the end-user authentication, sent as the "max_age" authorization parameter; the ID token must then carry an "auth_time" claim, which is checked against this value, "allowed_time_drift" included.
 *             authorization_params?: array<string, scalar|Param|null>,
 *             refresh_access_token?: bool|array{ // Renew the access token with the refresh token grant of RFC 6749, Section 6, so that it stays usable to call an API on behalf of the logged-in user. The provider only issues a refresh token when it was asked for one, e.g. with the "offline_access" scope, and the renewal needs the "expires_in" it is optional for the provider to report. Whether this is enabled or not, the tokens are held as the "oauth2_refresh_token", "oauth2_access_token" and "oauth2_access_token_expires_at" attributes of the security token, and the "security.authenticator.oidc_login.token_refresher.<firewall>" service renews them on demand. A provider rotating refresh tokens expects the previous one never to be replayed, which a session handler locking the session guarantees, and the default one does.
 *                 enabled?: bool|Param, // Resolved at compile time // Default: false
 *                 leeway?: int|Param, // How many seconds before its expiry the access token is renewed, so that one handed to a call in flight does not expire on the way. // Default: 30
 *             },
 *             enable_end_session?: bool|Param, // Enable RP-Initiated Logout via the OIDC end_session_endpoint. // Resolved at compile time // Default: false
 *             post_logout_redirect_path?: scalar|Param|null, // Path or route to redirect to after OIDC logout. // Default: "/"
 *             backchannel_logout?: bool|array{ // Accept the logout tokens the OIDC provider posts when one of its sessions ends.
 *                 enabled?: bool|Param, // Resolved at compile time // Default: false
 *                 path?: scalar|Param|null, // Path where the OIDC provider posts its logout tokens. // Resolved at compile time // Default: "/oidc/backchannel-logout"
 *                 cache?: scalar|Param|null, // Id of the cache pool remembering the ended provider sessions, shared by every server of the application. // Resolved at compile time // Default: "cache.security"
 *                 lifetime?: int|Param, // How long an ended provider session is remembered, in seconds; at least how long a session can stay idle. // Default: 86400
 *             },
 *         },
 *         form_login?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             remember_me?: bool|Param, // Deprecated: Setting the "security.firewalls..form_login.remember_me.remember_me" configuration option has no effect and is deprecated. It will be removed in Symfony 9.0. // Default: true
 *             success_handler?: scalar|Param|null, // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // Resolved at compile time
 *             check_path?: scalar|Param|null, // Resolved at compile time // Default: "/login_check"
 *             use_forward?: bool|Param, // Resolved at compile time // Default: false
 *             login_path?: scalar|Param|null, // Default: "/login"
 *             username_parameter?: scalar|Param|null, // Default: "_username"
 *             password_parameter?: scalar|Param|null, // Default: "_password"
 *             csrf_parameter?: scalar|Param|null, // Default: "_csrf_token"
 *             csrf_token_id?: scalar|Param|null, // Default: "authenticate"
 *             enable_csrf?: bool|Param, // Default: false
 *             post_only?: bool|Param, // Default: true
 *             form_only?: bool|Param, // Default: false
 *             always_use_default_target_path?: bool|Param, // Default: false
 *             default_target_path?: scalar|Param|null, // Default: "/"
 *             target_path_parameter?: scalar|Param|null, // Default: "_target_path"
 *             use_referer?: bool|Param, // Default: false
 *             failure_path?: scalar|Param|null, // Default: null
 *             failure_forward?: bool|Param, // Default: false
 *             failure_path_parameter?: scalar|Param|null, // Default: "_failure_path"
 *         },
 *         form_login_ldap?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             remember_me?: bool|Param, // Deprecated: Setting the "security.firewalls..form_login_ldap.remember_me.remember_me" configuration option has no effect and is deprecated. It will be removed in Symfony 9.0. // Default: true
 *             success_handler?: scalar|Param|null, // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // Resolved at compile time
 *             check_path?: scalar|Param|null, // Resolved at compile time // Default: "/login_check"
 *             use_forward?: bool|Param, // Resolved at compile time // Default: false
 *             login_path?: scalar|Param|null, // Default: "/login"
 *             username_parameter?: scalar|Param|null, // Default: "_username"
 *             password_parameter?: scalar|Param|null, // Default: "_password"
 *             csrf_parameter?: scalar|Param|null, // Default: "_csrf_token"
 *             csrf_token_id?: scalar|Param|null, // Default: "authenticate"
 *             enable_csrf?: bool|Param, // Default: false
 *             post_only?: bool|Param, // Default: true
 *             form_only?: bool|Param, // Default: false
 *             always_use_default_target_path?: bool|Param, // Default: false
 *             default_target_path?: scalar|Param|null, // Default: "/"
 *             target_path_parameter?: scalar|Param|null, // Default: "_target_path"
 *             use_referer?: bool|Param, // Default: false
 *             failure_path?: scalar|Param|null, // Default: null
 *             failure_forward?: bool|Param, // Default: false
 *             failure_path_parameter?: scalar|Param|null, // Default: "_failure_path"
 *             service?: scalar|Param|null, // Resolved at compile time // Default: "ldap"
 *             dn_string?: scalar|Param|null, // Default: "{user_identifier}"
 *             query_string?: scalar|Param|null,
 *             search_dn?: scalar|Param|null, // Default: ""
 *             search_password?: scalar|Param|null, // Default: ""
 *             ldap_users_only?: bool|Param, // Only bind users of class "Symfony\Component\Ldap\Security\LdapUser" against the LDAP server, and leave any other user to the regular password checker. // Resolved at compile time // Default: false
 *         },
 *         json_login?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             remember_me?: bool|Param, // Deprecated: Setting the "security.firewalls..json_login.remember_me.remember_me" configuration option has no effect and is deprecated. It will be removed in Symfony 9.0. // Default: true
 *             success_handler?: scalar|Param|null, // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // Resolved at compile time
 *             check_path?: scalar|Param|null, // Resolved at compile time // Default: "/login_check"
 *             use_forward?: bool|Param, // Resolved at compile time // Default: false
 *             login_path?: scalar|Param|null, // Default: "/login"
 *             username_path?: scalar|Param|null, // Default: "username"
 *             password_path?: scalar|Param|null, // Default: "password"
 *         },
 *         json_login_ldap?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             remember_me?: bool|Param, // Deprecated: Setting the "security.firewalls..json_login_ldap.remember_me.remember_me" configuration option has no effect and is deprecated. It will be removed in Symfony 9.0. // Default: true
 *             success_handler?: scalar|Param|null, // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // Resolved at compile time
 *             check_path?: scalar|Param|null, // Resolved at compile time // Default: "/login_check"
 *             use_forward?: bool|Param, // Resolved at compile time // Default: false
 *             login_path?: scalar|Param|null, // Default: "/login"
 *             username_path?: scalar|Param|null, // Default: "username"
 *             password_path?: scalar|Param|null, // Default: "password"
 *             service?: scalar|Param|null, // Resolved at compile time // Default: "ldap"
 *             dn_string?: scalar|Param|null, // Default: "{user_identifier}"
 *             query_string?: scalar|Param|null,
 *             search_dn?: scalar|Param|null, // Default: ""
 *             search_password?: scalar|Param|null, // Default: ""
 *             ldap_users_only?: bool|Param, // Only bind users of class "Symfony\Component\Ldap\Security\LdapUser" against the LDAP server, and leave any other user to the regular password checker. // Resolved at compile time // Default: false
 *         },
 *         access_token?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             remember_me?: bool|Param, // Deprecated: Setting the "security.firewalls..access_token.remember_me.remember_me" configuration option has no effect and is deprecated. It will be removed in Symfony 9.0. // Default: true
 *             success_handler?: scalar|Param|null, // Resolved at compile time
 *             failure_handler?: scalar|Param|null, // Resolved at compile time
 *             realm?: scalar|Param|null, // Default: null
 *             token_extractors?: Param|string|list<scalar|Param|null>,
 *             token_handler?: Param|string|array{
 *                 id?: scalar|Param|null, // Resolved at compile time
 *                 oidc_user_info?: Param|string|array{
 *                     base_uri?: scalar|Param|null, // Base URI of the userinfo endpoint on the OIDC server, or the OIDC server URI to use the discovery (require "discovery" to be configured). The latter must end with a slash when it has a path, as the discovery path is resolved against it as a relative URL.
 *                     discovery?: array{ // Enable the OIDC discovery.
 *                         cache?: array{
 *                             id?: scalar|Param|null, // Cache service id to use to cache the OIDC discovery configuration. // Resolved at compile time // Default: "cache.security.discovery"
 *                         },
 *                     },
 *                     claim?: scalar|Param|null, // Claim which contains the user identifier (e.g. sub, email, etc.). // Default: "sub"
 *                     client?: scalar|Param|null, // HttpClient service id to use to call the OIDC server. // Resolved at compile time
 *                 },
 *                 oidc?: array{
 *                     discovery?: array{ // Enable the OIDC discovery.
 *                         base_uri?: Param|string|list<scalar|Param|null>,
 *                         cache?: array{
 *                             id?: scalar|Param|null, // Cache service id to use to cache the OIDC discovery configuration. // Resolved at compile time // Default: "cache.security.discovery"
 *                         },
 *                         enforce_key_usage_verification?: bool|Param, // When enabled (default), only keys explicitly designated for signature (via "use":"sig" or a "key_ops" entry containing "sign"/"verify") are accepted. When disabled, keys without any usage designation are also accepted; keys explicitly restricted to encryption are still rejected. // Default: true
 *                         check_issuer?: bool|null|array<string, string|Param>,
 *                     },
 *                     claim?: scalar|Param|null, // Claim which contains the user identifier (e.g.: sub, email..). // Default: "sub"
 *                     audience?: Param|string|list<scalar|Param|null>,
 *                     issuers?: list<scalar|Param|null>,
 *                     algorithms?: list<scalar|Param|null>,
 *                     keyset?: scalar|Param|null, // JSON-encoded JWKSet used to sign the token (must contain a list of valid public keys).
 *                     encryption?: bool|array{
 *                         enabled?: bool|Param, // Resolved at compile time // Default: false
 *                         enforce?: bool|Param, // When enabled, the token shall be encrypted. // Default: false
 *                         algorithms?: list<scalar|Param|null>,
 *                         keyset?: scalar|Param|null, // JSON-encoded JWKSet used to decrypt the token (must contain a list of valid private keys).
 *                     },
 *                     allowed_time_drift?: int|Param, // Allowed time drift in seconds for token validation (iat, nbf, exp claims). // Default: 0
 *                     enforce_at_jwt_type?: bool|Param|null, // When enabled, the "typ" header of the token must be "at+jwt" or "application/at+jwt", as RFC 9068 requires from a JWT access token. This rejects the ID tokens issued for the same audience. Disable it only for providers that do not follow the profile. Defaults to false in 8.2 and to true as of 9.0. // Default: null
 *                 },
 *                 cas?: array{
 *                     validation_url?: scalar|Param|null, // CAS server validation URL
 *                     prefix?: scalar|Param|null, // CAS prefix // Default: "cas"
 *                     http_client?: scalar|Param|null, // HTTP Client service // Resolved at compile time // Default: null
 *                 },
 *                 oauth2?: Param|string|array{
 *                     http_client?: scalar|Param|null, // HttpClient service id the introspection endpoint is called with. Declare it as a scoped client whose "base_uri" is the introspection endpoint of your authorization server and whose "auth_basic" holds the credentials it authenticates with. Those are sent as given, where the "client_secret_basic" of RFC 6749 §2.3.1 form-urlencodes both halves, so encode a client id or a secret holding a colon, a plus or a space yourself. // Resolved at compile time
 *                     audience?: Param|string|list<scalar|Param|null>,
 *                     issuer?: scalar|Param|null, // Identifier of the authorization server, checked against the "iss" of the introspection response. // Default: null
 *                     claim?: scalar|Param|null, // Claim which contains the user identifier (e.g.: sub, username, email...). Defaults to "sub", falling back to "username". // Default: null
 *                     allowed_time_drift?: int|Param, // Allowed time drift in seconds when validating the "iat", "nbf" and "exp" of the introspection response. // Default: 0
 *                     cache?: array{ // Cache the introspection responses of active tokens, never beyond their "exp".
 *                         id?: scalar|Param|null, // Cache service id to use to cache the introspection responses. // Resolved at compile time
 *                         ttl?: int|Param, // Maximum lifetime in seconds of a cached introspection response. The shorter it is, the sooner a revoked token stops being accepted. // Default: 60
 *                     },
 *                     response_signature?: bool|array{ // Ask the authorization server for a signed introspection response (RFC 9701) and verify it.
 *                         enabled?: bool|Param, // Resolved at compile time // Default: false
 *                         enforce?: bool|Param, // When enabled (default), a plain JSON introspection response is refused. // Default: true
 *                         algorithms?: list<scalar|Param|null>,
 *                         discovery?: bool|array{ // Read the keys the introspection response is verified against from the RFC 8414 metadata of the authorization server, whose URL is derived from the "issuer" this handler already declares. Only the "jwks_uri" is read from it: which algorithms are accepted stays declared here, so that an authorization server cannot widen it by announcing more.
 *                             enabled?: bool|Param, // Resolved at compile time // Default: false
 *                             cache?: array{
 *                                 id?: scalar|Param|null, // Cache service id the metadata document and the keys it points at are stored in. // Resolved at compile time // Default: "cache.security.discovery"
 *                             },
 *                         },
 *                         keyset?: scalar|Param|null, // JSON-encoded JWKSet holding the public keys of your authorization server, the ones it announces at its "jwks_uri", which the introspection response is verified against. // Default: null
 *                     },
 *                 },
 *             },
 *             resource_metadata?: array{ // Declaring this node serves the RFC 9728 protected resource metadata document of the firewall at "/.well-known/oauth-protected-resource" and advertises its URL in the "resource_metadata" parameter of the "WWW-Authenticate" header, which is how a client discovers where to get a token this firewall accepts. The route is declared by the "security.route_loader" service, which the application must import. Make sure the route is reachable without a token.
 *                 resource?: scalar|Param|null, // The resource identifier of this firewall: an HTTPS URL without a fragment (e.g. "https://example.com/api"), read when the container is compiled, or a path (e.g. "/api") resolved against the origin of the request. Its path is inserted after the well-known path, as RFC 9728, Section 3.1 prescribes. Defaults to the origin of the request, which is what a firewall covering a whole application wants. // Resolved at compile time // Default: null
 *                 authorization_servers?: Param|string|list<scalar|Param|null>,
 *                 jwks_uri?: scalar|Param|null, // URL of the JWK Set holding the keys this resource signs its own responses with. Unrelated to the keys the access tokens are verified against, which belong to the authorization server. // Default: null
 *                 scopes_supported?: Param|string|list<scalar|Param|null>,
 *                 bearer_methods_supported?: Param|string|list<"header"|"body"|"query"|Param>,
 *                 resource_name?: scalar|Param|null, // Human-readable name of this resource, meant to be displayed to the end user. // Default: null
 *                 resource_documentation?: scalar|Param|null, // URL of the developer documentation of this resource. // Default: null
 *                 resource_policy_uri?: scalar|Param|null, // URL of the policy telling how the client may use the data this resource exposes. // Default: null
 *                 resource_tos_uri?: scalar|Param|null, // URL of the terms of service of this resource. // Default: null
 *             },
 *             dpop?: bool|array{ // Accepts only the access tokens bound to a key the request proves it holds (DPoP), presented under the "DPoP" scheme.
 *                 enabled?: bool|Param, // Resolved at compile time // Default: false
 *                 algorithms?: list<scalar|Param|null>,
 *                 cache?: scalar|Param|null, // The cache pool proofs are remembered in to refuse a replay, shared by all the instances of the application. // Resolved at compile time // Default: "cache.security"
 *                 proof_lifetime?: int|Param, // How long a proof is accepted after its "iat", in seconds. // Default: 60
 *                 allowed_time_drift?: int|Param, // Allowed time drift in seconds for the "iat" of a proof, both ways. // Default: 5
 *             },
 *         },
 *         http_basic?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             realm?: scalar|Param|null, // Default: "Secured Area"
 *         },
 *         http_basic_ldap?: array{
 *             provider?: scalar|Param|null, // Resolved at compile time
 *             realm?: scalar|Param|null, // Default: "Secured Area"
 *             service?: scalar|Param|null, // Resolved at compile time // Default: "ldap"
 *             dn_string?: scalar|Param|null, // Default: "{user_identifier}"
 *             query_string?: scalar|Param|null,
 *             search_dn?: scalar|Param|null, // Default: ""
 *             search_password?: scalar|Param|null, // Default: ""
 *             ldap_users_only?: bool|Param, // Only bind users of class "Symfony\Component\Ldap\Security\LdapUser" against the LDAP server, and leave any other user to the regular password checker. // Resolved at compile time // Default: false
 *         },
 *         remember_me?: array{
 *             secret?: Param|string|list<scalar|Param|null>,
 *             service?: scalar|Param|null, // Resolved at compile time
 *             user_providers?: Param|string|list<scalar|Param|null>,
 *             catch_exceptions?: bool|Param, // Default: true
 *             signature_properties?: list<scalar|Param|null>,
 *             token_provider?: Param|string|array{
 *                 service?: scalar|Param|null, // The service ID of a custom remember-me token provider. // Resolved at compile time
 *                 doctrine?: bool|array{
 *                     enabled?: bool|Param, // Resolved at compile time // Default: false
 *                     connection?: scalar|Param|null, // Resolved at compile time // Default: null
 *                 },
 *             },
 *             token_verifier?: scalar|Param|null, // The service ID of a custom rememberme token verifier. // Resolved at compile time
 *             name?: scalar|Param|null, // Default: "REMEMBERME"
 *             lifetime?: int|Param, // Default: 31536000
 *             path?: scalar|Param|null, // Default: "/"
 *             domain?: scalar|Param|null, // Default: null
 *             secure?: true|false|"auto"|Param, // Defaults to the value of "framework.session.cookie_secure", or to "auto". // Resolved at compile time
 *             httponly?: bool|Param, // Default: true
 *             samesite?: null|"lax"|"strict"|"none"|Param, // Defaults to the value of "framework.session.cookie_samesite", or to "lax".
 *             always_remember_me?: bool|Param, // Default: false
 *             remember_me_parameter?: scalar|Param|null, // Default: "_remember_me"
 *         },
 *         two_factor?: array{
 *             check_path?: scalar|Param|null, // Default: "/2fa_check"
 *             post_only?: bool|Param, // Default: true
 *             auth_form_path?: scalar|Param|null, // Default: "/2fa"
 *             always_use_default_target_path?: bool|Param, // Default: false
 *             default_target_path?: scalar|Param|null, // Default: "/"
 *             success_handler?: scalar|Param|null, // Default: null
 *             failure_handler?: scalar|Param|null, // Default: null
 *             authentication_required_handler?: scalar|Param|null, // Default: null
 *             auth_code_parameter_name?: scalar|Param|null, // Default: "_auth_code"
 *             trusted_parameter_name?: scalar|Param|null, // Default: "_trusted"
 *             remember_me_sets_trusted?: scalar|Param|null, // Default: false
 *             multi_factor?: bool|Param, // Default: false
 *             prepare_on_login?: bool|Param, // Default: false
 *             prepare_on_access_denied?: bool|Param, // Default: false
 *             enable_csrf?: scalar|Param|null, // Default: false
 *             csrf_parameter?: scalar|Param|null, // Default: "_csrf_token"
 *             csrf_token_id?: scalar|Param|null, // Default: "two_factor"
 *             csrf_header?: scalar|Param|null, // Default: null
 *             csrf_token_manager?: scalar|Param|null, // Default: "scheb_two_factor.csrf_token_manager"
 *             provider?: scalar|Param|null, // Default: null
 *         },
 *     }>,
 *     access_control?: list<array{ // Default: []
 *         request_matcher?: scalar|Param|null, // Resolved at compile time // Default: null
 *         requires_channel?: scalar|Param|null, // Default: null
 *         path?: scalar|Param|null, // Use the urldecoded format. // Default: null
 *         host?: scalar|Param|null, // Default: null
 *         port?: int|Param, // Resolved at compile time // Default: null
 *         ips?: Param|string|list<scalar|Param|null>,
 *         attributes?: array<string, scalar|Param|null>,
 *         route?: scalar|Param|null, // Default: null
 *         methods?: Param|string|list<scalar|Param|null>,
 *         allow_if?: scalar|Param|null, // Default: null
 *         roles?: Param|string|list<scalar|Param|null>,
 *     }>,
 *     role_hierarchy?: array<string, Param|string|list<scalar|Param|null>>,
 * }
 * @psalm-type SuluPreviewConfig = array{
 *     defaults?: array<mixed>,
 *     mode?: scalar|Param|null, // Default: "auto"
 *     delay?: scalar|Param|null, // Used for the delayed send of changes // Default: 500
 *     cache_adapter?: scalar|Param|null, // Define the symfony framework cache adapter for preview // Default: "cache.app"
 *     cache?: array{ // Deprecated: The "cache" option is deprecated. Use "cache_adapter" instead.
 *         type?: scalar|Param|null, // Default: null
 *         namespace?: scalar|Param|null, // Default: null
 *         apc?: array<mixed>,
 *         apcu?: array<mixed>,
 *         array?: array<mixed>,
 *         file_system?: array{
 *             directory?: scalar|Param|null, // Default: "%sulu.cache_dir%/preview"
 *             extension?: scalar|Param|null, // Default: null
 *             umask?: int|Param, // Default: 2
 *         },
 *         redis?: array{
 *             connection_id?: scalar|Param|null, // Default: null
 *             host?: scalar|Param|null, // Default: "127.0.0.1"
 *             port?: scalar|Param|null, // Default: "6379"
 *             password?: scalar|Param|null, // Default: null
 *             timeout?: scalar|Param|null, // Default: null
 *             database?: scalar|Param|null, // Default: null
 *         },
 *     },
 *     objects?: array{
 *         preview_link?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\PreviewBundle\\Domain\\Model\\PreviewLink"
 *         },
 *     },
 * }
 * @psalm-type FosJsRoutingConfig = array{
 *     serializer?: scalar|Param|null,
 *     routes_to_expose?: list<scalar|Param|null>,
 *     router?: scalar|Param|null, // Default: "router"
 *     request_context_base_url?: scalar|Param|null, // Default: null
 *     cache_control?: array{
 *         public?: bool|Param, // Default: false
 *         expires?: scalar|Param|null, // Default: null
 *         maxage?: scalar|Param|null, // Default: null
 *         smaxage?: scalar|Param|null, // Default: null
 *         vary?: list<scalar|Param|null>,
 *     },
 * }
 * @psalm-type CmfRoutingConfig = array{
 *     chain?: array{
 *         routers_by_id?: array<string, scalar|Param|null>,
 *         replace_symfony_router?: bool|Param, // Default: true
 *     },
 *     dynamic?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         route_collection_limit?: scalar|Param|null, // Default: 0
 *         generic_controller?: scalar|Param|null, // Default: null
 *         default_controller?: scalar|Param|null, // Default: null
 *         controllers_by_type?: array<string, scalar|Param|null>,
 *         controllers_by_class?: array<string, scalar|Param|null>,
 *         templates_by_class?: array<string, scalar|Param|null>,
 *         persistence?: array{
 *             phpcr?: bool|array{
 *                 enabled?: bool|Param, // Resolved at compile time // Default: false
 *                 manager_name?: scalar|Param|null, // Default: null
 *                 route_basepaths?: Param|string|list<scalar|Param|null>,
 *                 enable_initializer?: bool|Param, // Default: true
 *             },
 *             orm?: bool|array{
 *                 enabled?: bool|Param, // Resolved at compile time // Default: false
 *                 manager_name?: scalar|Param|null, // Default: null
 *                 route_class?: scalar|Param|null, // Default: "Symfony\\Cmf\\Bundle\\RoutingBundle\\Doctrine\\Orm\\Route"
 *             },
 *         },
 *         uri_filter_regexp?: scalar|Param|null, // Default: ""
 *         route_provider_service_id?: scalar|Param|null,
 *         route_filters_by_id?: array<string, scalar|Param|null>,
 *         content_repository_service_id?: scalar|Param|null,
 *         locales?: list<scalar|Param|null>,
 *         limit_candidates?: int|Param, // Default: 20
 *         match_implicit_locale?: bool|Param, // Default: true
 *         redirectable_url_matcher?: bool|Param, // Default: false
 *         auto_locale_pattern?: bool|Param, // Default: false
 *         url_generator?: scalar|Param|null, // URL generator service ID // Default: "cmf_routing.generator"
 *     },
 * }
 * @psalm-type StofDoctrineExtensionsConfig = array{
 *     orm?: array<string, array{ // Default: []
 *         translatable?: scalar|Param|null, // Default: false
 *         timestampable?: scalar|Param|null, // Default: false
 *         blameable?: scalar|Param|null, // Default: false
 *         sluggable?: scalar|Param|null, // Default: false
 *         tree?: scalar|Param|null, // Default: false
 *         loggable?: scalar|Param|null, // Default: false
 *         ip_traceable?: scalar|Param|null, // Default: false
 *         sortable?: scalar|Param|null, // Default: false
 *         softdeleteable?: scalar|Param|null, // Default: false
 *         uploadable?: scalar|Param|null, // Default: false
 *         reference_integrity?: scalar|Param|null, // Default: false
 *     }>,
 *     mongodb?: array<string, array{ // Default: []
 *         translatable?: scalar|Param|null, // Default: false
 *         timestampable?: scalar|Param|null, // Default: false
 *         blameable?: scalar|Param|null, // Default: false
 *         sluggable?: scalar|Param|null, // Default: false
 *         tree?: scalar|Param|null, // Default: false
 *         loggable?: scalar|Param|null, // Default: false
 *         ip_traceable?: scalar|Param|null, // Default: false
 *         sortable?: scalar|Param|null, // Default: false
 *         softdeleteable?: scalar|Param|null, // Default: false
 *         uploadable?: scalar|Param|null, // Default: false
 *         reference_integrity?: scalar|Param|null, // Default: false
 *     }>,
 *     class?: array{
 *         translatable?: scalar|Param|null, // Default: "Gedmo\\Translatable\\TranslatableListener"
 *         timestampable?: scalar|Param|null, // Default: "Gedmo\\Timestampable\\TimestampableListener"
 *         blameable?: scalar|Param|null, // Default: "Gedmo\\Blameable\\BlameableListener"
 *         sluggable?: scalar|Param|null, // Default: "Gedmo\\Sluggable\\SluggableListener"
 *         tree?: scalar|Param|null, // Default: "Gedmo\\Tree\\TreeListener"
 *         loggable?: scalar|Param|null, // Default: "Gedmo\\Loggable\\LoggableListener"
 *         sortable?: scalar|Param|null, // Default: "Gedmo\\Sortable\\SortableListener"
 *         softdeleteable?: scalar|Param|null, // Default: "Gedmo\\SoftDeleteable\\SoftDeleteableListener"
 *         uploadable?: scalar|Param|null, // Default: "Gedmo\\Uploadable\\UploadableListener"
 *         reference_integrity?: scalar|Param|null, // Default: "Gedmo\\ReferenceIntegrity\\ReferenceIntegrityListener"
 *     },
 *     softdeleteable?: array{
 *         handle_post_flush_event?: bool|Param, // Default: false
 *     },
 *     uploadable?: array{
 *         default_file_path?: scalar|Param|null, // Default: null
 *         mime_type_guesser_class?: scalar|Param|null, // Default: "Stof\\DoctrineExtensionsBundle\\Uploadable\\MimeTypeGuesserAdapter"
 *         default_file_info_class?: scalar|Param|null, // Default: "Stof\\DoctrineExtensionsBundle\\Uploadable\\UploadedFileInfo"
 *         validate_writable_directory?: bool|Param, // Default: true
 *     },
 *     default_locale?: scalar|Param|null, // Default: "en"
 *     translation_fallback?: bool|Param, // Default: false
 *     persist_default_translation?: bool|Param, // Default: false
 *     skip_translation_on_load?: bool|Param, // Default: false
 *     metadata_cache_pool?: scalar|Param|null, // Default: null
 * }
 * @psalm-type SuluActivityConfig = array{
 *     storage?: array{
 *         adapter?: scalar|Param|null, // Default: "doctrine"
 *         persist_payload?: bool|Param, // Default: false
 *     },
 *     objects?: array{
 *         activity?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\ActivityBundle\\Domain\\Model\\Activity"
 *         },
 *     },
 * }
 * @psalm-type SuluTrashConfig = array{
 *     objects?: array{
 *         trash_item?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\TrashBundle\\Domain\\Model\\TrashItem"
 *         },
 *     },
 * }
 * @psalm-type SuluReferenceConfig = array{
 *     objects?: array{
 *         reference?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Bundle\\ReferenceBundle\\Domain\\Model\\Reference"
 *         },
 *     },
 * }
 * @psalm-type SchebTwoFactorConfig = array{
 *     persister?: scalar|Param|null, // Default: "scheb_two_factor.persister.doctrine"
 *     model_manager_name?: scalar|Param|null, // Default: null
 *     security_tokens?: list<scalar|Param|null>,
 *     ip_whitelist?: list<scalar|Param|null>,
 *     ip_whitelist_provider?: scalar|Param|null, // Default: "scheb_two_factor.default_ip_whitelist_provider"
 *     two_factor_token_factory?: scalar|Param|null, // Default: "scheb_two_factor.default_token_factory"
 *     two_factor_provider_decider?: scalar|Param|null, // Default: "scheb_two_factor.default_provider_decider"
 *     two_factor_condition?: scalar|Param|null, // Default: null
 *     code_reuse_cache?: scalar|Param|null, // Default: null
 *     code_reuse_cache_duration?: int|Param, // Default: 60
 *     code_reuse_default_handler?: scalar|Param|null, // Default: null
 *     trusted_device?: bool|array{
 *         enabled?: scalar|Param|null, // Default: false
 *         manager?: scalar|Param|null, // Default: "scheb_two_factor.default_trusted_device_manager"
 *         lifetime?: int|Param, // Default: 5184000
 *         extend_lifetime?: bool|Param, // Default: false
 *         key?: scalar|Param|null, // Default: null
 *         cookie_name?: scalar|Param|null, // Default: "trusted_device"
 *         cookie_secure?: true|false|"auto"|Param, // Default: "auto"
 *         cookie_domain?: scalar|Param|null, // Default: null
 *         cookie_path?: scalar|Param|null, // Default: "/"
 *         cookie_same_site?: scalar|Param|null, // Default: "lax"
 *     },
 *     email?: bool|array{
 *         enabled?: scalar|Param|null, // Default: false
 *         mailer?: scalar|Param|null, // Default: null
 *         code_generator?: scalar|Param|null, // Default: "scheb_two_factor.security.email.default_code_generator"
 *         form_renderer?: scalar|Param|null, // Default: null
 *         sender_email?: scalar|Param|null, // Default: null
 *         sender_name?: scalar|Param|null, // Default: null
 *         template?: scalar|Param|null, // Default: "@SchebTwoFactor/Authentication/form.html.twig"
 *         digits?: int|Param, // Default: 4
 *     },
 * }
 * @psalm-type FlysystemConfig = array{
 *     storages?: array<string, array{ // Default: []
 *         adapter?: scalar|Param|null, // DEPRECATED: Use the new config format instead (e.g. "local:" instead of "adapter: local")
 *         options?: list<mixed>,
 *         asyncaws?: array{
 *             client?: scalar|Param|null, // The AsyncAws S3 client service name
 *             bucket?: scalar|Param|null, // The name of the AWS S3 bucket
 *             prefix?: scalar|Param|null, // Optional path prefix to prepend to all object keys // Default: ""
 *         },
 *         aws?: array{
 *             client?: scalar|Param|null, // The AWS S3 client service name
 *             bucket?: scalar|Param|null, // The name of the AWS S3 bucket
 *             prefix?: scalar|Param|null, // Optional path prefix to prepend to all object keys // Default: ""
 *             options?: list<mixed>,
 *             streamReads?: bool|Param, // Whether to use streaming for file reads // Default: true
 *         },
 *         azure?: array{
 *             client?: scalar|Param|null, // The Azure Blob Storage client service name
 *             container?: scalar|Param|null, // The name of the Azure Blob Storage container
 *             prefix?: scalar|Param|null, // Optional path prefix to prepend to all blob names // Default: ""
 *         },
 *         ftp?: array{
 *             host?: scalar|Param|null, // FTP host
 *             username?: scalar|Param|null, // FTP username
 *             password?: scalar|Param|null, // FTP password
 *             port?: int|Param, // FTP port number // Default: 21
 *             root?: scalar|Param|null, // FTP root directory // Default: ""
 *             passive?: bool|Param, // Use passive mode // Default: true
 *             ssl?: bool|Param, // Use SSL/TLS encryption // Default: false
 *             timeout?: int|Param, // Connection timeout in seconds // Default: 90
 *             ignore_passive_address?: scalar|Param|null, // Ignore passive address // Default: null
 *             utf8?: bool|Param, // Enable UTF8 mode // Default: false
 *             transfer_mode?: scalar|Param|null, // Transfer mode (FTP_ASCII or FTP_BINARY constant on ftp extension) // Default: null
 *             system_type?: null|"windows"|"unix"|Param, // FTP system type // Default: null
 *             timestamps_on_unix_listings_enabled?: bool|Param, // Enable timestamps on Unix listings // Default: false
 *             recurse_manually?: bool|Param, // Recurse directories manually // Default: true
 *             use_raw_list_options?: bool|Param|null, // Use raw list options // Default: null
 *             connectivityChecker?: scalar|Param|null, // Connectivity checker service name // Default: null
 *             permissions?: array{ // Unix permissions configuration for files and directories
 *                 file?: array{ // File permissions
 *                     public?: int|Param, // Public file permissions // Default: 420
 *                     private?: int|Param, // Private file permissions // Default: 384
 *                 },
 *                 dir?: array{ // Directory permissions
 *                     public?: int|Param, // Public directory permissions // Default: 493
 *                     private?: int|Param, // Private directory permissions // Default: 448
 *                 },
 *             },
 *         },
 *         gcloud?: array{
 *             client?: scalar|Param|null, // The Google Cloud Storage client service name
 *             bucket?: scalar|Param|null, // The name of the Google Cloud Storage bucket
 *             prefix?: scalar|Param|null, // Optional path prefix to prepend to all object keys // Default: ""
 *             visibility_handler?: scalar|Param|null, // Optional visibility handler service name // Default: null
 *             streamReads?: bool|Param, // Whether to use streaming for file reads // Default: false
 *         },
 *         gridfs?: array{
 *             bucket?: scalar|Param|null, // GridFS bucket service name (if using an existing bucket service) // Default: null
 *             prefix?: scalar|Param|null, // Optional path prefix to prepend to all file names // Default: ""
 *             database?: scalar|Param|null, // MongoDB database name // Default: null
 *             doctrine_connection?: scalar|Param|null, // Doctrine MongoDB connection name (mutually exclusive with mongodb_uri)
 *             mongodb_uri?: scalar|Param|null, // MongoDB connection URI (mutually exclusive with doctrine_connection)
 *             mongodb_uri_options?: list<mixed>,
 *             mongodb_driver_options?: list<mixed>,
 *         },
 *         lazy?: array{ // Lazy adapter for runtime storage selection
 *             source?: scalar|Param|null, // The service name of the storage to use at runtime
 *         },
 *         local?: array{
 *             directory?: scalar|Param|null, // Directory path for local storage
 *             lock?: int|Param, // Lock flags for file operations // Default: 0
 *             skip_links?: bool|Param, // Whether to skip symbolic links // Default: false
 *             lazy_root_creation?: bool|Param, // Whether to create the root directory lazily // Default: false
 *             permissions?: array{ // Unix permissions configuration for files and directories
 *                 file?: array{ // File permissions
 *                     public?: int|Param, // Public file permissions // Default: 420
 *                     private?: int|Param, // Private file permissions // Default: 384
 *                 },
 *                 dir?: array{ // Directory permissions
 *                     public?: int|Param, // Public directory permissions // Default: 493
 *                     private?: int|Param, // Private directory permissions // Default: 448
 *                 },
 *             },
 *         },
 *         memory?: array<mixed>,
 *         sftp?: array{
 *             host?: scalar|Param|null, // SFTP host
 *             username?: scalar|Param|null, // SFTP username
 *             password?: scalar|Param|null, // SFTP password (optional if using private key) // Default: null
 *             privateKey?: scalar|Param|null, // Path to private key file or private key content // Default: null
 *             passphrase?: scalar|Param|null, // Private key passphrase // Default: null
 *             port?: int|Param, // SFTP port number // Default: 22
 *             timeout?: int|Param, // Connection timeout in seconds // Default: 90
 *             hostFingerprint?: scalar|Param|null, // Host fingerprint for verification // Default: null
 *             connectivityChecker?: scalar|Param|null, // Connectivity checker service name // Default: null
 *             preferredAlgorithms?: list<mixed>,
 *             root?: scalar|Param|null, // SFTP root directory // Default: ""
 *             permissions?: array{ // Unix permissions configuration for files and directories
 *                 file?: array{ // File permissions
 *                     public?: int|Param, // Public file permissions // Default: 420
 *                     private?: int|Param, // Private file permissions // Default: 384
 *                 },
 *                 dir?: array{ // Directory permissions
 *                     public?: int|Param, // Public directory permissions // Default: 493
 *                     private?: int|Param, // Private directory permissions // Default: 448
 *                 },
 *             },
 *         },
 *         webdav?: array{
 *             client?: scalar|Param|null, // The WebDAV client service name
 *             prefix?: scalar|Param|null, // Optional path prefix to prepend to all paths // Default: ""
 *             visibility_handling?: "throw"|"ignore"|Param, // How to handle visibility operations // Default: "throw"
 *             manual_copy?: bool|Param, // Whether to handle copy operations manually // Default: false
 *             manual_move?: bool|Param, // Whether to handle move operations manually // Default: false
 *         },
 *         bunnycdn?: array{
 *             client?: scalar|Param|null, // The BunnyCDN client service name
 *             pull_zone?: scalar|Param|null, // The BunnyCDN pull zone name // Default: ""
 *         },
 *         service?: scalar|Param|null, // Reference to a custom adapter service (alternative to registered adapter types)
 *         visibility?: scalar|Param|null, // Default visibility for files // Default: null
 *         directory_visibility?: scalar|Param|null, // Default visibility for directories // Default: null
 *         retain_visibility?: scalar|Param|null, // Keeps the original file visibility (public/private) when copying or moving. // Default: null
 *         case_sensitive?: bool|Param, // Deprecated: The "case_sensitive" option is deprecated and will be removed in 4.0. // Default: true
 *         disable_asserts?: bool|Param, // Deprecated: The "disable_asserts" option is deprecated and will be removed in 4.0. // Default: false
 *         public_url?: list<scalar|Param|null>,
 *         path_normalizer?: scalar|Param|null, // Path normalizer service name (should implement League\Flysystem\PathNormalizer) // Default: null
 *         public_url_generator?: scalar|Param|null, // For adapter that do not provide public URLs or override adapter capabilities and public_url option, a public URL generator service name can be configured in the main Filesystem configuration (should implement League\Flysystem\UrlGeneration\PublicUrlGenerator) // Default: null
 *         temporary_url_generator?: scalar|Param|null, // For adapter that do not provide public URLs or override adapter capabilities, a temporary URL generator service name can be configured in the main Filesystem configuration (should implement League\Flysystem\UrlGeneration\TemporaryUrlGenerator) // Default: null
 *         read_only?: bool|Param, // Converts a file system to read-only // Default: false
 *     }>,
 * }
 * @psalm-type SuluContentConfig = array{
 *     content_resolver?: array{
 *         max_depth?: scalar|Param|null, // Default: 5
 *         template_metadata?: bool|Param, // Resolves "template" to an array with the "key", "group" and "tags" of the template instead of its key. // Default: false
 *     },
 *     request_workflows?: array<string, array{ // Default: []
 *         resources?: list<scalar|Param|null>,
 *         pre_validators?: list<mixed>,
 *         validators?: list<mixed>,
 *         required_user_approvals?: int|Param, // How many people must approve before the request counts as approved. Automated checks never count towards it, and self-review is refused, so these are other users holding the "review" permission. 0 means no user sign-off and is only accepted together with a validator marked "required: true", which then becomes the only thing holding the request. // Default: 1
 *     }>,
 * }
 * @psalm-type SuluArticleConfig = array{
 *     default_main_webspace?: Param|string|array<string, scalar|Param|null>,
 *     default_additional_webspaces?: list<array<string, scalar|Param|null>>,
 *     objects?: array{
 *         article?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Article\\Domain\\Model\\Article"
 *         },
 *         article_content?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Article\\Domain\\Model\\ArticleDimensionContent"
 *         },
 *     },
 *     smart_content?: array{
 *         default_limit?: int|Param, // The maximum number of articles a smart content returns when it sets neither a limit nor a page size // Default: 100
 *     },
 * }
 * @psalm-type SuluSnippetConfig = array{
 *     objects?: array{
 *         snippet?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Snippet\\Domain\\Model\\Snippet"
 *         },
 *         snippet_content?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Snippet\\Domain\\Model\\SnippetDimensionContent"
 *         },
 *         snippet_area?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Snippet\\Domain\\Model\\SnippetArea"
 *         },
 *     },
 * }
 * @psalm-type SuluPageConfig = array{
 *     objects?: array{
 *         page?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Page\\Domain\\Model\\Page"
 *         },
 *         page_content?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Page\\Domain\\Model\\PageDimensionContent"
 *         },
 *     },
 * }
 * @psalm-type SuluWebspaceConfig = array{
 *     objects?: array{
 *         webspace_settings?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Webspace\\Domain\\Model\\WebspaceSettings"
 *         },
 *         webspace_settings_content?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\Webspace\\Domain\\Model\\WebspaceSettingsDimensionContent"
 *         },
 *     },
 * }
 * @psalm-type SuluSearchConfig = array{
 *     admin?: array{
 *         resources?: list<array{ // Default: []
 *             name?: scalar|Param|null, // Default: null
 *             icon?: scalar|Param|null, // Default: null
 *             route?: array{
 *                 name?: scalar|Param|null,
 *                 resultToRouteName?: array<string, scalar|Param|null>,
 *                 resultToRoute?: array<string, scalar|Param|null>,
 *             },
 *             securityContext?: scalar|Param|null, // Default: null
 *             contexts?: list<scalar|Param|null>,
 *         }>,
 *     },
 * }
 * @psalm-type SuluCustomUrlConfig = array{
 *     objects?: array{
 *         custom_url?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\CustomUrl\\Domain\\Model\\CustomUrl"
 *         },
 *         custom_url_route?: array{
 *             model?: scalar|Param|null, // Default: "Sulu\\CustomUrl\\Domain\\Model\\CustomUrlRoute"
 *         },
 *     },
 * }
 * @psalm-type CmsigSealConfig = array{
 *     index_name_prefix?: scalar|Param|null, // Default: ""
 *     schemas?: array<string, array{ // Default: []
 *         dir?: scalar|Param|null,
 *         engine?: scalar|Param|null, // Default: null
 *     }>,
 *     engines?: array<string, array{ // Default: []
 *         adapter?: scalar|Param|null,
 *     }>,
 * }
 * @psalm-type DoctrineMigrationsConfig = array{
 *     enable_service_migrations?: bool|Param, // Whether to enable fetching migrations from the service container. // Default: false
 *     migrations_paths?: array<string, scalar|Param|null>,
 *     services?: array<string, scalar|Param|null>,
 *     factories?: array<string, scalar|Param|null>,
 *     storage?: array{ // Storage to use for migration status metadata.
 *         table_storage?: array{ // The default metadata storage, implemented as a table in the database.
 *             table_name?: scalar|Param|null, // Default: null
 *             version_column_name?: scalar|Param|null, // Default: null
 *             version_column_length?: scalar|Param|null, // Default: null
 *             executed_at_column_name?: scalar|Param|null, // Default: null
 *             execution_time_column_name?: scalar|Param|null, // Default: null
 *         },
 *     },
 *     migrations?: list<scalar|Param|null>,
 *     connection?: scalar|Param|null, // Connection name to use for the migrations database. // Default: null
 *     em?: scalar|Param|null, // Entity manager name to use for the migrations database (available when doctrine/orm is installed). // Default: null
 *     all_or_nothing?: scalar|Param|null, // Run all migrations in a transaction. // Default: false
 *     check_database_platform?: scalar|Param|null, // Adds an extra check in the generated migrations to allow execution only on the same platform as they were initially generated on. // Default: true
 *     custom_template?: scalar|Param|null, // Custom template path for generated migration classes. // Default: null
 *     organize_migrations?: scalar|Param|null, // Organize migrations mode. Possible values are: "BY_YEAR", "BY_YEAR_AND_MONTH", false // Default: false
 *     enable_profiler?: bool|Param, // Whether or not to enable the profiler collector to calculate and visualize migration status. This adds some queries overhead. // Default: false
 *     transactional?: bool|Param, // Whether or not to wrap migrations in a single transaction. // Default: true
 * }
 * @psalm-type ConfigType = array{
 *     imports?: ImportsConfig,
 *     parameters?: ParametersConfig,
 *     services?: ServicesConfig,
 *     router?: RouterConfig,
 *     cache?: CacheConfig,
 *     asset?: AssetConfig,
 *     serializer?: SerializerConfig,
 *     validation?: ValidationConfig,
 *     translation?: TranslationConfig,
 *     lock?: LockConfig,
 *     messenger?: MessengerConfig,
 *     workflow?: WorkflowConfig,
 *     html_sanitizer?: HtmlSanitizerConfig,
 *     type_info?: TypeInfoConfig,
 *     property_access?: PropertyAccessConfig,
 *     property_info?: PropertyInfoConfig,
 *     uid?: UidConfig,
 *     http_client?: HttpClientConfig,
 *     mailer?: MailerConfig,
 *     framework?: FrameworkConfig,
 *     twig?: TwigConfig,
 *     monolog?: MonologConfig,
 *     sulu_core?: SuluCoreConfig,
 *     doctrine?: DoctrineConfig,
 *     fos_rest?: FosRestConfig,
 *     jms_serializer?: JmsSerializerConfig,
 *     fos_http_cache?: FosHttpCacheConfig,
 *     sulu_admin?: SuluAdminConfig,
 *     sulu_persistence?: SuluPersistenceConfig,
 *     sulu_contact?: SuluContactConfig,
 *     sulu_media?: SuluMediaConfig,
 *     sulu_security?: SuluSecurityConfig,
 *     sulu_category?: SuluCategoryConfig,
 *     sulu_tag?: SuluTagConfig,
 *     sulu_website?: SuluWebsiteConfig,
 *     sulu_location?: SuluLocationConfig,
 *     sulu_http_cache?: SuluHttpCacheConfig,
 *     sulu_markup?: SuluMarkupConfig,
 *     massive_build?: MassiveBuildConfig,
 *     security?: SecurityConfig,
 *     sulu_preview?: SuluPreviewConfig,
 *     fos_js_routing?: FosJsRoutingConfig,
 *     cmf_routing?: CmfRoutingConfig,
 *     stof_doctrine_extensions?: StofDoctrineExtensionsConfig,
 *     sulu_activity?: SuluActivityConfig,
 *     sulu_trash?: SuluTrashConfig,
 *     sulu_reference?: SuluReferenceConfig,
 *     scheb_two_factor?: SchebTwoFactorConfig,
 *     flysystem?: FlysystemConfig,
 *     sulu_content?: SuluContentConfig,
 *     sulu_article?: SuluArticleConfig,
 *     sulu_snippet?: SuluSnippetConfig,
 *     sulu_page?: SuluPageConfig,
 *     sulu_webspace?: SuluWebspaceConfig,
 *     sulu_search?: SuluSearchConfig,
 *     sulu_custom_url?: SuluCustomUrlConfig,
 *     cmsig_seal?: CmsigSealConfig,
 *     doctrine_migrations?: DoctrineMigrationsConfig,
 *     "when@dev"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         serializer?: SerializerConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         lock?: LockConfig,
 *         messenger?: MessengerConfig,
 *         workflow?: WorkflowConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         uid?: UidConfig,
 *         http_client?: HttpClientConfig,
 *         mailer?: MailerConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         monolog?: MonologConfig,
 *         sulu_core?: SuluCoreConfig,
 *         doctrine?: DoctrineConfig,
 *         fos_rest?: FosRestConfig,
 *         jms_serializer?: JmsSerializerConfig,
 *         fos_http_cache?: FosHttpCacheConfig,
 *         sulu_admin?: SuluAdminConfig,
 *         sulu_persistence?: SuluPersistenceConfig,
 *         sulu_contact?: SuluContactConfig,
 *         sulu_media?: SuluMediaConfig,
 *         sulu_security?: SuluSecurityConfig,
 *         sulu_category?: SuluCategoryConfig,
 *         sulu_tag?: SuluTagConfig,
 *         sulu_website?: SuluWebsiteConfig,
 *         sulu_location?: SuluLocationConfig,
 *         sulu_http_cache?: SuluHttpCacheConfig,
 *         sulu_markup?: SuluMarkupConfig,
 *         massive_build?: MassiveBuildConfig,
 *         web_profiler?: WebProfilerConfig,
 *         sulu_test?: SuluTestConfig,
 *         debug?: DebugConfig,
 *         security?: SecurityConfig,
 *         sulu_preview?: SuluPreviewConfig,
 *         fos_js_routing?: FosJsRoutingConfig,
 *         cmf_routing?: CmfRoutingConfig,
 *         stof_doctrine_extensions?: StofDoctrineExtensionsConfig,
 *         sulu_activity?: SuluActivityConfig,
 *         sulu_trash?: SuluTrashConfig,
 *         sulu_reference?: SuluReferenceConfig,
 *         scheb_two_factor?: SchebTwoFactorConfig,
 *         flysystem?: FlysystemConfig,
 *         sulu_content?: SuluContentConfig,
 *         sulu_article?: SuluArticleConfig,
 *         sulu_snippet?: SuluSnippetConfig,
 *         sulu_page?: SuluPageConfig,
 *         sulu_webspace?: SuluWebspaceConfig,
 *         sulu_search?: SuluSearchConfig,
 *         sulu_custom_url?: SuluCustomUrlConfig,
 *         cmsig_seal?: CmsigSealConfig,
 *         doctrine_migrations?: DoctrineMigrationsConfig,
 *     },
 *     "when@prod"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         serializer?: SerializerConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         lock?: LockConfig,
 *         messenger?: MessengerConfig,
 *         workflow?: WorkflowConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         uid?: UidConfig,
 *         http_client?: HttpClientConfig,
 *         mailer?: MailerConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         monolog?: MonologConfig,
 *         sulu_core?: SuluCoreConfig,
 *         doctrine?: DoctrineConfig,
 *         fos_rest?: FosRestConfig,
 *         jms_serializer?: JmsSerializerConfig,
 *         fos_http_cache?: FosHttpCacheConfig,
 *         sulu_admin?: SuluAdminConfig,
 *         sulu_persistence?: SuluPersistenceConfig,
 *         sulu_contact?: SuluContactConfig,
 *         sulu_media?: SuluMediaConfig,
 *         sulu_security?: SuluSecurityConfig,
 *         sulu_category?: SuluCategoryConfig,
 *         sulu_tag?: SuluTagConfig,
 *         sulu_website?: SuluWebsiteConfig,
 *         sulu_location?: SuluLocationConfig,
 *         sulu_http_cache?: SuluHttpCacheConfig,
 *         sulu_markup?: SuluMarkupConfig,
 *         massive_build?: MassiveBuildConfig,
 *         security?: SecurityConfig,
 *         sulu_preview?: SuluPreviewConfig,
 *         fos_js_routing?: FosJsRoutingConfig,
 *         cmf_routing?: CmfRoutingConfig,
 *         stof_doctrine_extensions?: StofDoctrineExtensionsConfig,
 *         sulu_activity?: SuluActivityConfig,
 *         sulu_trash?: SuluTrashConfig,
 *         sulu_reference?: SuluReferenceConfig,
 *         scheb_two_factor?: SchebTwoFactorConfig,
 *         flysystem?: FlysystemConfig,
 *         sulu_content?: SuluContentConfig,
 *         sulu_article?: SuluArticleConfig,
 *         sulu_snippet?: SuluSnippetConfig,
 *         sulu_page?: SuluPageConfig,
 *         sulu_webspace?: SuluWebspaceConfig,
 *         sulu_search?: SuluSearchConfig,
 *         sulu_custom_url?: SuluCustomUrlConfig,
 *         cmsig_seal?: CmsigSealConfig,
 *         doctrine_migrations?: DoctrineMigrationsConfig,
 *     },
 *     "when@stage"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         serializer?: SerializerConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         lock?: LockConfig,
 *         messenger?: MessengerConfig,
 *         workflow?: WorkflowConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         uid?: UidConfig,
 *         http_client?: HttpClientConfig,
 *         mailer?: MailerConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         monolog?: MonologConfig,
 *         sulu_core?: SuluCoreConfig,
 *         doctrine?: DoctrineConfig,
 *         fos_rest?: FosRestConfig,
 *         jms_serializer?: JmsSerializerConfig,
 *         fos_http_cache?: FosHttpCacheConfig,
 *         sulu_admin?: SuluAdminConfig,
 *         sulu_persistence?: SuluPersistenceConfig,
 *         sulu_contact?: SuluContactConfig,
 *         sulu_media?: SuluMediaConfig,
 *         sulu_security?: SuluSecurityConfig,
 *         sulu_category?: SuluCategoryConfig,
 *         sulu_tag?: SuluTagConfig,
 *         sulu_website?: SuluWebsiteConfig,
 *         sulu_location?: SuluLocationConfig,
 *         sulu_http_cache?: SuluHttpCacheConfig,
 *         sulu_markup?: SuluMarkupConfig,
 *         massive_build?: MassiveBuildConfig,
 *         security?: SecurityConfig,
 *         sulu_preview?: SuluPreviewConfig,
 *         fos_js_routing?: FosJsRoutingConfig,
 *         cmf_routing?: CmfRoutingConfig,
 *         stof_doctrine_extensions?: StofDoctrineExtensionsConfig,
 *         sulu_activity?: SuluActivityConfig,
 *         sulu_trash?: SuluTrashConfig,
 *         sulu_reference?: SuluReferenceConfig,
 *         scheb_two_factor?: SchebTwoFactorConfig,
 *         flysystem?: FlysystemConfig,
 *         sulu_content?: SuluContentConfig,
 *         sulu_article?: SuluArticleConfig,
 *         sulu_snippet?: SuluSnippetConfig,
 *         sulu_page?: SuluPageConfig,
 *         sulu_webspace?: SuluWebspaceConfig,
 *         sulu_search?: SuluSearchConfig,
 *         sulu_custom_url?: SuluCustomUrlConfig,
 *         cmsig_seal?: CmsigSealConfig,
 *         doctrine_migrations?: DoctrineMigrationsConfig,
 *     },
 *     "when@test"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         serializer?: SerializerConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         lock?: LockConfig,
 *         messenger?: MessengerConfig,
 *         workflow?: WorkflowConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         uid?: UidConfig,
 *         http_client?: HttpClientConfig,
 *         mailer?: MailerConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         monolog?: MonologConfig,
 *         sulu_core?: SuluCoreConfig,
 *         doctrine?: DoctrineConfig,
 *         fos_rest?: FosRestConfig,
 *         jms_serializer?: JmsSerializerConfig,
 *         fos_http_cache?: FosHttpCacheConfig,
 *         sulu_admin?: SuluAdminConfig,
 *         sulu_persistence?: SuluPersistenceConfig,
 *         sulu_contact?: SuluContactConfig,
 *         sulu_media?: SuluMediaConfig,
 *         sulu_security?: SuluSecurityConfig,
 *         sulu_category?: SuluCategoryConfig,
 *         sulu_tag?: SuluTagConfig,
 *         sulu_website?: SuluWebsiteConfig,
 *         sulu_location?: SuluLocationConfig,
 *         sulu_http_cache?: SuluHttpCacheConfig,
 *         sulu_markup?: SuluMarkupConfig,
 *         massive_build?: MassiveBuildConfig,
 *         web_profiler?: WebProfilerConfig,
 *         sulu_test?: SuluTestConfig,
 *         debug?: DebugConfig,
 *         security?: SecurityConfig,
 *         sulu_preview?: SuluPreviewConfig,
 *         fos_js_routing?: FosJsRoutingConfig,
 *         cmf_routing?: CmfRoutingConfig,
 *         stof_doctrine_extensions?: StofDoctrineExtensionsConfig,
 *         sulu_activity?: SuluActivityConfig,
 *         sulu_trash?: SuluTrashConfig,
 *         sulu_reference?: SuluReferenceConfig,
 *         scheb_two_factor?: SchebTwoFactorConfig,
 *         flysystem?: FlysystemConfig,
 *         sulu_content?: SuluContentConfig,
 *         sulu_article?: SuluArticleConfig,
 *         sulu_snippet?: SuluSnippetConfig,
 *         sulu_page?: SuluPageConfig,
 *         sulu_webspace?: SuluWebspaceConfig,
 *         sulu_search?: SuluSearchConfig,
 *         sulu_custom_url?: SuluCustomUrlConfig,
 *         cmsig_seal?: CmsigSealConfig,
 *         doctrine_migrations?: DoctrineMigrationsConfig,
 *     },
 *     "when@website"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         serializer?: SerializerConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         lock?: LockConfig,
 *         messenger?: MessengerConfig,
 *         workflow?: WorkflowConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         uid?: UidConfig,
 *         http_client?: HttpClientConfig,
 *         mailer?: MailerConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         monolog?: MonologConfig,
 *         sulu_core?: SuluCoreConfig,
 *         doctrine?: DoctrineConfig,
 *         fos_rest?: FosRestConfig,
 *         jms_serializer?: JmsSerializerConfig,
 *         fos_http_cache?: FosHttpCacheConfig,
 *         sulu_admin?: SuluAdminConfig,
 *         sulu_persistence?: SuluPersistenceConfig,
 *         sulu_contact?: SuluContactConfig,
 *         sulu_media?: SuluMediaConfig,
 *         sulu_security?: SuluSecurityConfig,
 *         sulu_category?: SuluCategoryConfig,
 *         sulu_tag?: SuluTagConfig,
 *         sulu_website?: SuluWebsiteConfig,
 *         sulu_location?: SuluLocationConfig,
 *         sulu_http_cache?: SuluHttpCacheConfig,
 *         sulu_markup?: SuluMarkupConfig,
 *         massive_build?: MassiveBuildConfig,
 *         security?: SecurityConfig,
 *         sulu_preview?: SuluPreviewConfig,
 *         fos_js_routing?: FosJsRoutingConfig,
 *         cmf_routing?: CmfRoutingConfig,
 *         stof_doctrine_extensions?: StofDoctrineExtensionsConfig,
 *         sulu_activity?: SuluActivityConfig,
 *         sulu_trash?: SuluTrashConfig,
 *         sulu_reference?: SuluReferenceConfig,
 *         scheb_two_factor?: SchebTwoFactorConfig,
 *         flysystem?: FlysystemConfig,
 *         sulu_content?: SuluContentConfig,
 *         sulu_article?: SuluArticleConfig,
 *         sulu_snippet?: SuluSnippetConfig,
 *         sulu_page?: SuluPageConfig,
 *         sulu_webspace?: SuluWebspaceConfig,
 *         sulu_search?: SuluSearchConfig,
 *         sulu_custom_url?: SuluCustomUrlConfig,
 *         cmsig_seal?: CmsigSealConfig,
 *         doctrine_migrations?: DoctrineMigrationsConfig,
 *     },
 *     ...<string, ExtensionType|array{ // extra keys must follow the when@%env% pattern or match an extension alias
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         ...<string, ExtensionType>,
 *     }>
 * }
 */
final class App
{
    /**
     * @param ConfigType $config
     *
     * @psalm-return ConfigType
     */
    public static function config(array $config): array
    {
        /** @var ConfigType $config */
        $config = AppReference::config($config);

        return $config;
    }
}

namespace Symfony\Component\Routing\Loader\Configurator;

/**
 * This class provides array-shapes for configuring the routes of an application.
 *
 * Example:
 *
 *     ```php
 *     // config/routes.php
 *     namespace Symfony\Component\Routing\Loader\Configurator;
 *
 *     return Routes::config([
 *         'controllers' => [
 *             'resource' => 'routing.controllers',
 *         ],
 *     ]);
 *     ```
 *
 * @psalm-type RouteConfig = array{
 *     path: string|array<string,string>,
 *     controller?: string,
 *     template?: string,
 *     redirect_to_route?: string,
 *     redirect_to?: string,
 *     methods?: string|list<string>,
 *     requirements?: array<string,string>,
 *     defaults?: array<string,mixed>,
 *     options?: array<string,mixed>,
 *     host?: string|array<string,string>,
 *     schemes?: string|list<string>,
 *     condition?: string,
 *     add_condition?: string,
 *     locale?: string,
 *     format?: string,
 *     utf8?: bool,
 *     stateless?: bool,
 *     firewall?: string,
 * }
 * @psalm-type ImportConfig = array{
 *     resource: string,
 *     type?: string,
 *     exclude?: string|list<string>,
 *     prefix?: string|array<string,string>,
 *     name_prefix?: string,
 *     trailing_slash_on_root?: bool,
 *     controller?: string,
 *     methods?: string|list<string>,
 *     requirements?: array<string,string>,
 *     defaults?: array<string,mixed>,
 *     options?: array<string,mixed>,
 *     host?: string|array<string,string>,
 *     schemes?: string|list<string>,
 *     condition?: string,
 *     add_condition?: string,
 *     locale?: string,
 *     format?: string,
 *     utf8?: bool,
 *     stateless?: bool,
 *     firewall?: string,
 * }
 * @psalm-type AliasConfig = array{
 *     alias: string,
 *     deprecated?: array{package:string, version:string, message?:string},
 * }
 * @psalm-type RoutesConfig = array{
 *     "when@dev"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     "when@prod"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     "when@stage"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     "when@test"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     "when@website"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     ...<string, RouteConfig|ImportConfig|AliasConfig>
 * }
 */
final class Routes
{
    /**
     * @param RoutesConfig $config
     *
     * @psalm-return RoutesConfig
     */
    public static function config(array $config): array
    {
        return $config;
    }
}
