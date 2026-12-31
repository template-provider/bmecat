# Security

Please report a security problem only through GitHub: open the
[Security tab](https://github.com/template-provider/bmecat/security) of this repository and choose "Report a
vulnerability". The report stays private until a fix is released. Please do not open a public issue.

Helpful are the versions of the library and of PHP, and a few lines of code that show the problem.

Only the latest release gets fixes.

The library writes XML and does not read files from others. Texts in a catalog cannot add elements to it. What a text
means, for example HTML in `DESCRIPTION_LONG`, is not checked: clean it before you pass it on if others can change it.
