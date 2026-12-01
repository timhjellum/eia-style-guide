const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin")
const TerserPlugin = require("terser-webpack-plugin")


const path = require('path')

module.exports = {
	mode: 'production',
	entry: './src/build-scripts/imports-navigator.js',
	output: {
<<<<<<< HEAD
		path: path.resolve(__dirname, '../../'),
=======
		//path: path.resolve(__dirname, 'Y://reports//'),
		path: 'T://global//',
>>>>>>> ded9afb40c0e5479dd3a9681cad116aacbed8297
		filename: 'scripts/global.navigator.min.js',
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
		{
			test: /\.(less)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader']
		}
		]
	},

	optimization: {
		//minimize: true,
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
			}),
			new CssMinimizerPlugin()
		],
	},

	plugins: [
		new MiniCssExtractPlugin({ filename: 'styles/global.navigator.min.css' }),
	],
	externals: {
		jquery: "jQuery",
		jqueryui: "jqueryui"
	},
}