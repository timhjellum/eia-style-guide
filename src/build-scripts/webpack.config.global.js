const path = require('path')
const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin")
const TerserPlugin = require("terser-webpack-plugin")




module.exports = {
	mode: 'production',
	devtool: 'source-map',
	entry: './src/build-scripts/imports-global.js',
	output: {
		path: path.resolve(__dirname, '../../'),
		filename: 'scripts/global.min.js',
		publicPath: '/global/'
	},
	stats: {
		colors: true,
		modules: true,
		reasons: true,
		errorDetails: true
	},

	module: {
		rules: [{
			test: /\.js$/,
			exclude: /(node_modules)/,
			use: {
				loader: 'babel-loader',
				options: {
					presets: ['@babel/preset-env']
				}
			}
		},
		{
			test: /\.(css)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader', 'less-loader']
		},
<<<<<<< HEAD
		{
			test: /\.less$/,
			use: [
				MiniCssExtractPlugin.loader,
				'style-loader',
				'css-loader',
				{
					loader: 'postcss-loader',
					options: {
						postcssOptions: {
							plugins: [
								//new HtmlWebpackPlugin({
								//			template: 'index.html',
								//		}),
								// Autoprefixer removes outdated/legacy prefixes by default based on your browserslist config
								['autoprefixer', { remove: true }]
							],
						},
					},
				},
				'less-loader',
			],
		},
=======
{
        test: /\.less$/,
        use: [
        MiniCssExtractPlugin.loader,
          'style-loader',
          'css-loader',
          {
            loader: 'postcss-loader',
            options: {
              postcssOptions: {
                plugins: [
//new HtmlWebpackPlugin({
//			template: 'index.html',
//		}),
                  // Autoprefixer removes outdated/legacy prefixes by default based on your browserslist config
                  ['autoprefixer', { remove: true }]
                ],
              },
            },
          },
          'less-loader',
        ],
      },
>>>>>>> ded9afb40c0e5479dd3a9681cad116aacbed8297
		{
			test: /\.(ttf)$/,
			use: [
				{
					loader: 'file-loader',
					options: {
						name: '[name].[ext]',
						outputPath: '/fonts'
					}
				}
			]
		}]
	},

	optimization: {
		minimize: true,

		minimizer: [
			new TerserPlugin({
				terserOptions: {
					parse: {
						ecma: 8
					},
					compress: {
						ecma: 5,
						warnings: false,
						comparisons: false,
						inline: 2
					},
					output: {
						ecma: 5,
						comments: false,
						ascii_only: true
					}
				},
				//sourceMap: shouldUseSourceMap
			}),
			new CssMinimizerPlugin()
		],
	},

	plugins: [
		new MiniCssExtractPlugin({ filename: 'styles/global.min.css' }),
	],
	externals: {
		jquery: "jQuery",
		jqueryui: "jqueryui"
	},
}