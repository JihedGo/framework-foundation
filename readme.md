Framework is a set of tools and solutions for solving common problems.if you think about it , most applications have similar requirements ( authentication , form validations , etc ) are essentials features.It would be inefficient to repeatedly write these features for every new project , to save time.

Framework were introduced into the ecosystem to rapidly build projects.Frameworks are meant to provide a basic foundation that can be built upon to develop a custom applications.

There are dozens of PHP frameworks available ( Slim, Laravel, Symfony ) are the most popular frameworks.

Some frameworks are minimalistic , providing only the basic requirements for most projects.Other frameworks provide everything but kitchen sink.

## Configuring Virtual Hosts in Apache

Virtual hosts are a feature for hosting multiple sites under single server.

By default , Apache can handle a single domain , which is localhost.Since we have a single domain, we're only able to have a single site.

If you plan on using PHP for your career , you're likely going to work with multiple sites on your machine.

One solution is to create a folder for each site and access that site via a folder.

That can work , but it can be annoying to type out the entire folder to access a single site.Ideally , we should have  a custom domains pointing to our sites.That's what a virtual host is.We can create  a custom domain in Apache.if we access a specific domain , files related to the domain are loaded.We can avoid accessing the wrong site.

Creating a virtual hosts by updating Apache's configuration.We can open the configuration in Apache.

The httpd.conf file contains the configuration for Apache.

Configuration files support the feature of importing additional configuration files.Similar to PHP, it can be overwhelming to have a single file for all your configuration.To keep files slim , you can split your configuration into separate files.

A configuration file can be included with Include directive.Directives are similar to statements in PHP.

They're lines of code for executing specific instructions.The only difference is they're referred to as directives instead of statements.

The include directive loads an external configuration file.

The file we're interested in has a comment above it saying virtual hosts. ( `conf/extra/httpd-vhosts.conf` )

```apache
<VirtualHost *:80>
    ServerName phpigg.local
    DocumentRoot "C:/xampp/htdocs/framework-foundation/public"
</VirtualHost>
```

hosts

`# XAMP virtual hosts 127.0.0.1 phpiggy.local`

## Configuring PHP

phpinfo() is defined by the PHP language ; this function generates a page with a complete list of settings for the current installation of PHP.**head on over** to the browser to view the results.

What about modifying the configuration?

PHP provides us with two options for modifying the configuration.

firstly , we can use the official configuration file. ( php.ini )

PHP has a dedicated documentation page for these settings.

PHP allows you to configure various settings, from memory limits to disabling errors.

We can configure PHP through the configuration file.however , there's another solution , which is by using a PHP function.

Not every setting can be modified with a function."changeable" column indicates which settings are modifiable through PHP's function or the configuration file.

If a column says PHP_INI_SYSTEM or PERDIR, the setting can't be modified through a PHP script.

As for everthing else, you'll be able to alter the setting via a PHP script.

`echo ini_get()`

ini_get function returns a specific configuration setting.

ini_set() : gives us the option to override the current PHP configuration settings.

you may be wondering , what are the difference between using the ini_set over directly configuring the official configuration file? modification applied to the configuration file apply to all PHP scripts , whereas the ini_set function only affects the current script.

## Application class

Frameworks provide generic tools for solving common problems ( Router, Validation, Database, Template engine , Container ).

The framework should to be modular.If a developer wants to use routing without the other tools , they should be able to do so.Not every project is going to need a complete suite of tools , but what if a developer does need to use every tool ? in that case , they would have to configure a framework's tools to work alongside each other.that's not ideal.

A better solution would be to provide an additional class for managing the framework's tools.Rather than requiring developers to initialize each tool, the application class can handle most of the work.

You can think of the application class as the glue for other tools related to the framework.

Typically , there are two types of files you'll have in a project.firstly , you'll have files containing code related to your application.secondly , there are files for configuring the server.

Ideally , these files should be separate from one another.

The purpose of the source directory is to contain code related to our application's logic.

Files for configuring the server should not be placed inside this directory.

In most cases, framework would not be bundled in the same directory as the application.Typically , they're shipped as packages that can be installed with a project.However , to save time , we're going to bundle the code under a single project.To keep things organized , we're going to separate our application code and framework code into separate directories.

It's standard practice for the folder names to reflect the namespace of the classes.

## Bootstrapping an Application

We have a class called Application for preparing the framework's tools.

Since it's a class, we must create an instance of this class.

* The most logical location to perform this action is from within the **public/index.php file**.
* The file responsible for  handling all requests is the public/index.php file.

for each page in our application , we must duplicate the code for instantiating the app class.

Rather than duplicating code, let's outsource this logic into a separate file.The index file responsible for initializing the application.It should not be responsible for configuring our framework or preparing other files.The index file shouldn't have to worry about loading files.

* We should outsource this logic to a different file.
* bootstrap.php ; we're creating this file from within the application folder because the code we're about to write will be specific to our application. the word bootstrap is a term to describe a piece of code responsible for loading other files and configuring the project.
* we are not calling the run() ; the reason is simple; the job of this file is to load and configure the files necessary for our application.Starting the application should be the job of our files in the public directory.

Command Line

Autoloading is a feature for automatically including classes in our project whenever a class is referenced.

This process can be performed without additional tooling.

The purpose of command line is to use a tool called Composer.It will use to help us with autoloading code.

PHP is flexible language , we have a lot of liberty with formatting code.

take the following code snippet:

```php
if(true){
}
if(true)
{
}
```

there are two conditional statements:

* The first conditional statement has the opening curly bracket on the first line, whereas
* The second has it on a different line.
  Both formatting are valid.this flexibility can potentially cause issues.
  If you're working on a codebase with other developers, inconsistent formatting can lead to reading issues.we're only touching the tip of the iceberg.Designing classes is another concern when collaborating on projects.

a group of developers have decided to create standards for other developers to follow in their projects.

By standardizing how code is written and formatted , projects become more consistent.these standards are highly popular.

PSR is stands for PHP Standards Recommendations.If you're working on a large projects, you're likely to adopt multiple standards.

PHP-FIG team has created a standard for autoloading classes is the PSR-4.Writing the code to follow this standard takes time.Luckily , we don't have to , Composer automatically support autoloading.best of all , it adheres to the PSR-4 standard.

Composer is one of the most popular tools for managing dependencies.

What is a dependency?

imagine we had two files called `index.php` and `utility.php`

```php
// index
include 'utility.php';
foo();
// utility.php
function foo(){
   echo "hello world";
}
```

without including the utility file, our script wouldn't work.we can consider the utility file a dependency.

* A dependency is a piece of additional code that is relied on by another program.therefore, we have a dependency on our hands.Dependencies are common in most applications.
* Composer is a dependency manager for PHP.It's capable of downloading a package along with its dependencies.

## Generating Autoload files

`composer.json`

```json
 "autoload": {
        "psr-4": {
            "Framework\\":"src/Framework",
            "App\\":"src/App"
	}
    }
```

`composer dump-autoload`

composer creates a vendor directory for storing files generated.

A sugar function is a function for simplifying a few steps of code.typically , sugar functions are less than five lines of code.

## Creating a Router Class

A router class is responsible for registering and dispatching routes.

Router class should be separated class because we want our tools to be standalone.
